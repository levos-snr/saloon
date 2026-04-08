<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\ServiceCategory;
use App\Models\ServiceSubcategory;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Purchase;
use App\Models\Bill;
use App\Models\Feedback;
use App\Models\Offer;
use App\Models\BeforeAfterGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function home()
    {
        $customerId = session('user_id');
        $upcomingAppointments = Appointment::where('Reg_no', $customerId)
            ->where('Date', '>=', now()->format('Y-m-d'))
            ->count();
        $totalPurchases = Purchase::where('Reg_id', $customerId)->sum('Total') ?? 0;
        $activeOffers = Offer::where('reg_id', $customerId)
            ->whereIn('status', ['generated', 'sent'])
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('generated_at')
            ->limit(3)
            ->get();

        return view('customer.home', compact('upcomingAppointments', 'totalPurchases', 'activeOffers'));
    }

    public function viewProfile()
    {
        $user = User::find(session('user_id'));
        $offers = Offer::where('reg_id', session('user_id'))
            ->orderByDesc('generated_at')
            ->limit(6)
            ->get();

        return view('customer.profile.view', compact('user', 'offers'));
    }

    public function viewGallery()
    {
        $gallery = BeforeAfterGallery::where('customer_reg_id', session('user_id'))
            ->with('staff', 'serviceSubcategory')
            ->orderByDesc('captured_at')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('customer.profile.gallery', compact('gallery'));
    }

    public function editProfileForm()
    {
        $user = User::find(session('user_id'));
        return view('customer.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            'mobile' => 'required',
            'dob' => 'nullable|date|before:today',
        ]);
        User::find(session('user_id'))->update([
            'F_name' => $request->fname,
            'L_name' => $request->lname,
            'Mobile' => $request->mobile,
            'DOB' => $request->dob,
        ]);
        return redirect()->route('customer.profile.view')->with('success', 'Profile updated');
    }

    public function changePasswordForm()
    {
        return view('customer.password.change');
    }

    public function changePassword(Request $request)
    {
        $request->validate(['old_password' => 'required', 'password' => 'required|confirmed']);
        // Placeholder implementation
        return redirect()->back()->with('success', 'Password changed');
    }

    public function deleteAccount()
    {
        User::find(session('user_id'))->delete();
        session()->flush();
        return redirect()->route('login')->with('success', 'Account deleted');
    }

    public function viewServices()
    {
        $categories = ServiceCategory::with('serviceSubcategories')->get();
        return view('customer.service.view', compact('categories'));
    }

    public function viewAppointments()
    {
        $appointments = Appointment::where('Reg_no', session('user_id'))
            ->with('serviceCategory', 'serviceSubcategory', 'staff')
            ->paginate(10);
        return view('customer.appointment.view', compact('appointments'));
    }

    public function bookAppointmentForm()
    {
        $categories = ServiceCategory::with('serviceSubcategories')->get();
        $arPrefill = session('ar_booking_prefill');
 
        // Load staff users so the booking form can show a staff picker
        $staff = User::whereHas('loginCredentials', function ($q) {
            $q->where('Role_id', 2);
        })->get();

        if ($arPrefill && !old('service')) {
            $prefillService = (int) ($arPrefill['service_subcategory_id'] ?? 0);
            if ($prefillService > 0) {
                $matchedCategory = null;
                foreach ($categories as $category) {
                    if ($category->serviceSubcategories->contains('ser_cat_id', $prefillService)) {
                        $matchedCategory = $category->Cat_id;
                        break;
                    }
                }

                if ($matchedCategory) {
                    session()->flashInput([
                        'service_category' => $matchedCategory,
                        'service' => $prefillService,
                    ]);
                }
            }

            session()->forget('ar_booking_prefill');
        }

        return view('customer.appointment.create', compact('categories', 'staff'));
    }


    public function storeAppointment(Request $request)
    {
        $request->validate([
            'service_category' => 'required|exists:tbl_service_category,Cat_id',
            'service' => 'required|exists:tbl_category,ser_cat_id',
            'date' => 'required|date|after:today',
            'time' => 'required',
            'staff' => 'required|exists:tbl_registration,Reg_id',
        ]);

        Appointment::create([
            'Reg_no' => session('user_id'),
            'Cat_id' => $request->service_category,
            'ser_cat_id' => $request->service,
            'Date' => $request->date,
            'Time' => $request->time,
            'Staff_id' => $request->staff,
            'Status' => 1, // Pending
        ]);

        app(\App\Services\NotificationService::class)->notify(
            session('user_id'),
            'Appointment booked',
            'Your appointment was booked successfully and is now pending confirmation.',
            'appointment',
            route('customer.appointments.view')
        );

        return redirect()->route('customer.appointments.view')->with('success', 'Appointment booked successfully');
    }

    public function cancelAppointment($id)
    {
        Appointment::find($id)->update(['Status' => 4]); // 4 = Cancelled
        app(\App\Services\NotificationService::class)->notify(
            session('user_id'),
            'Appointment cancelled',
            'Your appointment was cancelled.',
            'appointment',
            route('customer.appointments.view')
        );
        return redirect()->back()->with('success', 'Appointment cancelled');
    }

    public function viewItems()
    {
        $items = Item::with('brand', 'category')->paginate(12);
        return view('customer.item.view', compact('items'));
    }

    public function viewItemDetail($id)
    {
        $item = Item::with('brand', 'category')->find($id);
        return view('customer.item.detail', compact('item'));
    }

    public function viewCart()
    {
        $cart = session('cart', []);
        return view('customer.cart.view', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $cart = session('cart', []);
        $itemId = $request->item_id;
        $quantity = $request->quantity ?? 1;
        
        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity'] += $quantity;
        } else {
            $item = Item::find($itemId);
            $cart[$itemId] = [
                'id' => $item->Item_id,
                'name' => $item->Item_name,
                'price' => $item->Item_price,
                'quantity' => $quantity,
            ];
        }
        
        session(['cart' => $cart]);
        return redirect()->route('customer.cart.view')->with('success', 'Item added to cart');
    }

    public function removeFromCart($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Item removed from cart');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Cart is empty');
        }

        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        
        // Create purchases
        foreach ($cart as $item) {
            Purchase::create([
                'Reg_id' => session('user_id'),
                'Date' => now()->format('Y-m-d'),
                'Item_id' => $item['id'],
                'Quantity' => $item['quantity'],
                'Total' => $item['price'] * $item['quantity'],
                'Status' => 0, // Pending
            ]);
        }

        session()->forget('cart');
        app(\App\Services\NotificationService::class)->notify(
            session('user_id'),
            'Order placed',
            'Your order has been placed and is awaiting processing.',
            'order',
            route('customer.purchases.view')
        );
        return redirect()->route('customer.purchases.view')->with('success', 'Order placed successfully');
    }

    public function redeemOffer($id)
    {
        $offer = Offer::where('Offer_id', $id)
            ->where('reg_id', session('user_id'))
            ->firstOrFail();

        if (in_array($offer->status, ['redeemed', 'expired'], true)) {
            return redirect()->back()->with('error', 'Offer is no longer available.');
        }

        if ($offer->expires_at && now()->greaterThan($offer->expires_at)) {
            $offer->update(['status' => 'expired']);
            return redirect()->back()->with('error', 'Offer has expired.');
        }

        $offer->update(['status' => 'redeemed', 'redeemed_at' => now()]);
        app(\App\Services\NotificationService::class)->notify(
            session('user_id'),
            'Offer redeemed',
            'Your offer ' . $offer->code . ' has been redeemed successfully.',
            'offer',
            route('customer.profile.view')
        );

        return redirect()->back()->with('success', 'Offer redeemed successfully.');
    }

    public function viewPurchases()
    {
        $purchases = Purchase::where('Reg_id', session('user_id'))
            ->with('item')
            ->paginate(10);
        return view('customer.purchase.view', compact('purchases'));
    }

    public function viewBills()
    {
        $bills = Bill::where('Reg_id', session('user_id'))
            ->with('item')
            ->paginate(10);
        return view('customer.bill.view', compact('bills'));
    }

    public function processPayment(Request $request)
    {
        // Placeholder payment processing
        return redirect()->back()->with('success', 'Payment processed');
    }

    public function viewFeedback()
    {
        $feedback = Feedback::where('Reg_id', session('user_id'))->paginate(10);
        return view('customer.feedback.view', compact('feedback'));
    }

    public function createFeedbackForm()
    {
        return view('customer.feedback.create');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate(['message' => 'required|string|max:100']);
        Feedback::create([
            'Reg_id' => session('user_id'),
            'Date' => now()->format('Y-m-d'),
            'Feed_msg' => $request->message,
            'status' => 0,
        ]);
        return redirect()->route('customer.feedback.view')->with('success', 'Feedback submitted');
    }

    public function editFeedbackForm($id)
    {
        $feedback = Feedback::find($id);
        return view('customer.feedback.edit', compact('feedback'));
    }

    public function updateFeedback(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:100']);
        Feedback::find($id)->update(['Feed_msg' => $request->message]);
        return redirect()->route('customer.feedback.view')->with('success', 'Feedback updated');
    }

    public function deleteFeedback($id)
    {
        Feedback::find($id)->delete();
        return redirect()->back()->with('success', 'Feedback deleted');
    }

}
