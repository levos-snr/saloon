<?php
// FILE PATH: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use App\Models\Login;
use App\Models\Appointment;
use App\Models\Leave;
use App\Models\Feedback;
use App\Models\ServiceCategory;
use App\Models\ServiceSubcategory;
use App\Models\Item;
use App\Models\Brand;
use App\Models\ItemCategory;
use App\Models\Bill;
use App\Models\Purchase;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function home()
    {
        $totalCustomers    = User::whereHas('loginCredentials', fn($q) => $q->where('Role_id', 1))->count();
        $totalStaff        = User::whereHas('loginCredentials', fn($q) => $q->where('Role_id', 2))->count();
        $totalAppointments = Appointment::count();
        $pendingLeaves     = Leave::where('Status', 'pending')->count();
        $totalRevenue      = Bill::where('Status', 1)->sum('Total_amount') ?? 0;
        $todayAppointments = Appointment::where('Date', now()->format('Y-m-d'))->count();
        $pendingFeedback   = Feedback::where('status', 0)->count();
        $lowStockItems     = Item::where('Item_stock', '<=', 5)->count();

        $recentAppointments = Appointment::with('customer', 'staff', 'serviceSubcategory')
            ->orderBy('Date', 'desc')
            ->orderBy('Time', 'desc')
            ->limit(5)
            ->get();

        $recentFeedback = Feedback::with('user')
            ->orderBy('Date', 'desc')
            ->limit(5)
            ->get();

        return view('admin.home', compact(
            'totalCustomers', 'totalStaff', 'totalAppointments',
            'pendingLeaves', 'totalRevenue', 'todayAppointments',
            'pendingFeedback', 'lowStockItems',
            'recentAppointments', 'recentFeedback'
        ));
    }

    // ─── Customer Management ──────────────────────────────────────────────────

    public function viewCustomers()
    {
        $customers = User::whereHas('loginCredentials', fn($q) => $q->where('Role_id', 1))
            ->with('loginCredentials', 'district')
            ->orderBy('Reg_id', 'desc')
            ->paginate(15);

        return view('admin.customer.view', compact('customers'));
    }

    public function viewCustomer($id)
    {
        $customer = User::with('loginCredentials', 'district', 'appointments.serviceSubcategory', 'purchases.item')
            ->findOrFail($id);

        $appointmentCount = Appointment::where('Reg_no', $id)->count();
        $totalSpent       = Purchase::where('Reg_id', $id)->sum('Total');

        return view('admin.customer.detail', compact('customer', 'appointmentCount', 'totalSpent'));
    }

    public function toggleCustomerStatus($id)
    {
        $user = User::findOrFail($id);
        $user->update(['Status' => $user->Status ? 0 : 1]);

        $login = Login::where('Reg_id', $id)->first();
        if ($login) {
            $login->update(['Status' => $user->Status]);
        }

        $msg = $user->Status ? 'Customer activated.' : 'Customer deactivated.';
        return redirect()->back()->with('success', $msg);
    }

    public function deleteCustomer($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.customers.view')->with('success', 'Customer deleted successfully.');
    }

    // ─── Staff Management ─────────────────────────────────────────────────────

    public function viewStaff()
    {
        $staff = User::whereHas('loginCredentials', fn($q) => $q->where('Role_id', 2))
            ->with('loginCredentials', 'staffDetails.category', 'district')
            ->orderBy('Reg_id', 'desc')
            ->paginate(15);

        return view('admin.staff.view', compact('staff'));
    }

    public function viewStaffMember($id)
    {
        $member = User::with('loginCredentials', 'staffDetails.category', 'district')
            ->findOrFail($id);

        $appointmentCount  = Appointment::where('Staff_id', $id)->count();
        $completedCount    = Appointment::where('Staff_id', $id)->where('Status', 3)->count();
        $pendingLeaves     = Leave::where('Reg_id', $id)->where('Status', 'pending')->count();

        return view('admin.staff.detail', compact('member', 'appointmentCount', 'completedCount', 'pendingLeaves'));
    }

    public function addStaffForm()
    {
        $categories = ServiceCategory::where('Status', 1)->get();
        $districts  = District::orderBy('Dis_name')->get();
        return view('admin.staff.add', compact('categories', 'districts'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'fname'         => 'required|string|max:50',
            'lname'         => 'required|string|max:50',
            'email'         => 'required|email|unique:tbl_registration,Email',
            'password'      => 'required|string|min:6|confirmed',
            'mobile'        => 'required|string|max:15',
            'gender'        => 'required|in:Male,Female',
            'house_name'    => 'required|string|max:70',
            'city'          => 'required|string|max:20',
            'district'      => 'required|exists:tbl_district,Dis_id',
            'category'      => 'required|exists:tbl_service_category,Cat_id',
            'qualification' => 'required|string|max:50',
            'university'    => 'required|string|max:50',
            'year_of_pass'  => 'required|integer|digits:4',
            'experience'    => 'required|string|max:10',
        ]);

        $user = User::create([
            'F_name'     => $request->fname,
            'L_name'     => $request->lname,
            'Email'      => $request->email,
            'Mobile'     => $request->mobile,
            'Gender'     => $request->gender,
            'House_name' => $request->house_name,
            'City'       => $request->city,
            'Dis_id'     => $request->district,
            'Image'      => 'default.jpg',
            'Status'     => 1,
        ]);

        Login::create([
            'Username' => $request->email,
            'Password' => Hash::make($request->password),
            'Role_id'  => 2,
            'Reg_id'   => $user->Reg_id,
            'Status'   => 1,
        ]);

        Staff::create([
            'Reg_id'        => $user->Reg_id,
            'Cat_id'        => $request->category,
            'Qualification' => $request->qualification,
            'University'    => $request->university,
            'Year_of_pass'  => $request->year_of_pass,
            'Experience'    => $request->experience,
        ]);

        return redirect()->route('admin.staff.view')->with('success', 'Staff member added successfully.');
    }

    public function editStaffForm($id)
    {
        $member     = User::with('staffDetails', 'loginCredentials')->findOrFail($id);
        $categories = ServiceCategory::where('Status', 1)->get();
        $districts  = District::orderBy('Dis_name')->get();
        return view('admin.staff.edit', compact('member', 'categories', 'districts'));
    }

    public function updateStaff(Request $request, $id)
    {
        $request->validate([
            'fname'         => 'required|string|max:50',
            'lname'         => 'required|string|max:50',
            'mobile'        => 'required|string|max:15',
            'gender'        => 'required|in:Male,Female',
            'house_name'    => 'required|string|max:70',
            'city'          => 'required|string|max:20',
            'district'      => 'required|exists:tbl_district,Dis_id',
            'category'      => 'required|exists:tbl_service_category,Cat_id',
            'qualification' => 'required|string|max:50',
            'university'    => 'required|string|max:50',
            'year_of_pass'  => 'required|integer|digits:4',
            'experience'    => 'required|string|max:10',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'F_name'     => $request->fname,
            'L_name'     => $request->lname,
            'Mobile'     => $request->mobile,
            'Gender'     => $request->gender,
            'House_name' => $request->house_name,
            'City'       => $request->city,
            'Dis_id'     => $request->district,
        ]);

        Staff::updateOrCreate(
            ['Reg_id' => $id],
            [
                'Cat_id'        => $request->category,
                'Qualification' => $request->qualification,
                'University'    => $request->university,
                'Year_of_pass'  => $request->year_of_pass,
                'Experience'    => $request->experience,
            ]
        );

        return redirect()->route('admin.staff.view')->with('success', 'Staff member updated successfully.');
    }

    public function toggleStaffStatus($id)
    {
        $user  = User::findOrFail($id);
        $login = Login::where('Reg_id', $id)->first();

        $newStatus = $user->Status ? 0 : 1;
        $user->update(['Status' => $newStatus]);
        if ($login) $login->update(['Status' => $newStatus]);

        $msg = $newStatus ? 'Staff member activated.' : 'Staff member deactivated.';
        return redirect()->back()->with('success', $msg);
    }

    public function deleteStaff($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.staff.view')->with('success', 'Staff member deleted.');
    }

    public function resetStaffPassword(Request $request, $id)
    {
        $request->validate(['password' => 'required|min:6|confirmed']);

        $login = Login::where('Reg_id', $id)->firstOrFail();
        $login->update(['Password' => Hash::make($request->password)]);

        return redirect()->back()->with('success', 'Password reset successfully.');
    }

    // ─── Appointment Management ───────────────────────────────────────────────

    public function viewAppointments(Request $request)
    {
        $query = Appointment::with('customer', 'staff', 'serviceCategory', 'serviceSubcategory');

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }
        if ($request->filled('date')) {
            $query->where('Date', $request->date);
        }
        if ($request->filled('search')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('F_name', 'like', '%' . $request->search . '%')
                  ->orWhere('L_name', 'like', '%' . $request->search . '%');
            });
        }

        $appointments = $query->orderBy('Date', 'desc')->orderBy('Time', 'desc')->paginate(15);

        return view('admin.appointment.view', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|integer|between:1,5']);

        Appointment::findOrFail($id)->update(['Status' => $request->status]);

        return redirect()->back()->with('success', 'Appointment status updated.');
    }

    public function deleteAppointment($id)
    {
        Appointment::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Appointment deleted.');
    }

    // ─── Leave Management ─────────────────────────────────────────────────────

    public function viewLeaves(Request $request)
    {
        $query = Leave::with('user');

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        $leaves = $query->orderBy('Date', 'desc')->paginate(15);

        return view('admin.leave.view', compact('leaves'));
    }

    public function approveLeave($id)
    {
        Leave::findOrFail($id)->update(['Status' => 'approved']);
        return redirect()->back()->with('success', 'Leave approved.');
    }

    public function rejectLeave($id)
    {
        Leave::findOrFail($id)->update(['Status' => 'rejected']);
        return redirect()->back()->with('success', 'Leave rejected.');
    }

    public function deleteLeave($id)
    {
        Leave::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Leave request deleted.');
    }

    // ─── Feedback Management ──────────────────────────────────────────────────

    public function viewFeedback(Request $request)
    {
        $query = Feedback::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $feedback = $query->orderBy('Date', 'desc')->paginate(15);

        return view('admin.feedback.view', compact('feedback'));
    }

    public function publishFeedback($id)
    {
        Feedback::findOrFail($id)->update(['status' => 1]);
        return redirect()->back()->with('success', 'Feedback published.');
    }

    public function unpublishFeedback($id)
    {
        Feedback::findOrFail($id)->update(['status' => 0]);
        return redirect()->back()->with('success', 'Feedback unpublished.');
    }

    public function deleteFeedback($id)
    {
        Feedback::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Feedback deleted.');
    }

    // ─── Service Category Management ──────────────────────────────────────────

    public function viewServiceCategories()
    {
        $categories = ServiceCategory::withCount('serviceSubcategories')->paginate(15);
        return view('admin.service.categories', compact('categories'));
    }

    public function addCategoryForm()
    {
        return view('admin.service.add_category');
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['cat_name' => 'required|string|max:50|unique:tbl_service_category,Cat_name']);

        ServiceCategory::create(['Cat_name' => $request->cat_name, 'Status' => 1]);

        return redirect()->route('admin.service.categories')->with('success', 'Service category added.');
    }

    public function editCategoryForm($id)
    {
        $category = ServiceCategory::findOrFail($id);
        return view('admin.service.edit_category', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate(['cat_name' => 'required|string|max:50']);

        ServiceCategory::findOrFail($id)->update([
            'Cat_name' => $request->cat_name,
            'Status'   => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.service.categories')->with('success', 'Category updated.');
    }

    public function deleteCategory($id)
    {
        ServiceCategory::findOrFail($id)->delete();
        return redirect()->route('admin.service.categories')->with('success', 'Category deleted.');
    }

    // ─── Service (Subcategory) Management ────────────────────────────────────

    public function viewServices(Request $request)
    {
        $query = ServiceSubcategory::with('serviceCategory');

        if ($request->filled('category')) {
            $query->where('Cat_id', $request->category);
        }

        $services   = $query->paginate(15);
        $categories = ServiceCategory::where('Status', 1)->get();

        return view('admin.service.view', compact('services', 'categories'));
    }

    public function addServiceForm()
    {
        $categories = ServiceCategory::where('Status', 1)->get();
        return view('admin.service.add', compact('categories'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:50',
            'category'     => 'required|exists:tbl_service_category,Cat_id',
            'price'        => 'required|integer|min:1',
        ]);

        ServiceSubcategory::create([
            'ser_cat_name'  => $request->service_name,
            'Cat_id'        => $request->category,
            'ser_cat_price' => $request->price,
            'status'        => 1,
        ]);

        return redirect()->route('admin.services.view')->with('success', 'Service added successfully.');
    }

    public function editServiceForm($id)
    {
        $service    = ServiceSubcategory::findOrFail($id);
        $categories = ServiceCategory::where('Status', 1)->get();
        return view('admin.service.edit', compact('service', 'categories'));
    }

    public function updateService(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:50',
            'category'     => 'required|exists:tbl_service_category,Cat_id',
            'price'        => 'required|integer|min:1',
        ]);

        ServiceSubcategory::findOrFail($id)->update([
            'ser_cat_name'  => $request->service_name,
            'Cat_id'        => $request->category,
            'ser_cat_price' => $request->price,
            'status'        => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.services.view')->with('success', 'Service updated successfully.');
    }

    public function deleteService($id)
    {
        ServiceSubcategory::findOrFail($id)->delete();
        return redirect()->route('admin.services.view')->with('success', 'Service deleted.');
    }

    // ─── Item Management ──────────────────────────────────────────────────────

    public function viewItems(Request $request)
    {
        $query = Item::with('brand', 'category');

        if ($request->filled('category')) {
            $query->where('Item_Cat_id', $request->category);
        }
        if ($request->filled('brand')) {
            $query->where('Brand_id', $request->brand);
        }

        $items      = $query->paginate(15);
        $categories = ItemCategory::all();
        $brands     = Brand::all();

        return view('admin.item.view', compact('items', 'categories', 'brands'));
    }

    public function addItemForm()
    {
        $brands     = Brand::where('Status', 1)->get();
        $categories = ItemCategory::where('Status', 1)->get();
        return view('admin.item.add', compact('brands', 'categories'));
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:50',
            'brand'     => 'required|exists:tbl_brand,Brand_id',
            'category'  => 'required|exists:tbl_item_category,Item_Cat_id',
            'price'     => 'required|integer|min:1',
            'stock'     => 'required|integer|min:0',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = 'default.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        Item::create([
            'Item_name'    => $request->item_name,
            'Brand_id'     => $request->brand,
            'Item_Cat_id'  => $request->category,
            'Item_price'   => $request->price,
            'Item_stock'   => $request->stock,
            'Item_image'   => $imagePath,
            'status'       => 1,
        ]);

        return redirect()->route('admin.items.view')->with('success', 'Item added successfully.');
    }

    public function editItemForm($id)
    {
        $item       = Item::findOrFail($id);
        $brands     = Brand::where('Status', 1)->get();
        $categories = ItemCategory::where('Status', 1)->get();
        return view('admin.item.edit', compact('item', 'brands', 'categories'));
    }

    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'item_name' => 'required|string|max:50',
            'brand'     => 'required|exists:tbl_brand,Brand_id',
            'category'  => 'required|exists:tbl_item_category,Item_Cat_id',
            'price'     => 'required|integer|min:1',
            'stock'     => 'required|integer|min:0',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $item = Item::findOrFail($id);

        $data = [
            'Item_name'   => $request->item_name,
            'Brand_id'    => $request->brand,
            'Item_Cat_id' => $request->category,
            'Item_price'  => $request->price,
            'Item_stock'  => $request->stock,
            'status'      => $request->has('status') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            $data['Item_image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items.view')->with('success', 'Item updated successfully.');
    }

    public function deleteItem($id)
    {
        Item::findOrFail($id)->delete();
        return redirect()->route('admin.items.view')->with('success', 'Item deleted.');
    }

    // ─── Brand Management ─────────────────────────────────────────────────────

    public function viewBrands()
    {
        $brands = Brand::withCount('items')->paginate(15);
        return view('admin.brand.view', compact('brands'));
    }

    public function addBrandForm()
    {
        return view('admin.brand.add');
    }

    public function storeBrand(Request $request)
    {
        $request->validate(['brand_name' => 'required|string|max:20|unique:tbl_brand,Brand_name']);

        Brand::create(['Brand_name' => $request->brand_name, 'Status' => 1]);

        return redirect()->route('admin.brands.view')->with('success', 'Brand added.');
    }

    public function editBrandForm($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand'));
    }

    public function updateBrand(Request $request, $id)
    {
        $request->validate(['brand_name' => 'required|string|max:20']);

        Brand::findOrFail($id)->update([
            'Brand_name' => $request->brand_name,
            'Status'     => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.brands.view')->with('success', 'Brand updated.');
    }

    public function deleteBrand($id)
    {
        Brand::findOrFail($id)->delete();
        return redirect()->route('admin.brands.view')->with('success', 'Brand deleted.');
    }

    // ─── Item Category Management ─────────────────────────────────────────────

    public function viewItemCategories()
    {
        $categories = ItemCategory::withCount('items')->paginate(15);
        return view('admin.item_category.view', compact('categories'));
    }

    public function addItemCategoryForm()
    {
        return view('admin.item_category.add');
    }

    public function storeItemCategory(Request $request)
    {
        $request->validate([
            'cat_name'    => 'required|string|max:50',
            'description' => 'nullable|string|max:100',
        ]);

        ItemCategory::create([
            'Item_Cat_name' => $request->cat_name,
            'Description'   => $request->description,
            'Status'        => 1,
        ]);

        return redirect()->route('admin.item-categories.view')->with('success', 'Item category added.');
    }

    public function editItemCategoryForm($id)
    {
        $category = ItemCategory::findOrFail($id);
        return view('admin.item_category.edit', compact('category'));
    }

    public function updateItemCategory(Request $request, $id)
    {
        $request->validate([
            'cat_name'    => 'required|string|max:50',
            'description' => 'nullable|string|max:100',
        ]);

        ItemCategory::findOrFail($id)->update([
            'Item_Cat_name' => $request->cat_name,
            'Description'   => $request->description,
            'Status'        => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->route('admin.item-categories.view')->with('success', 'Category updated.');
    }

    public function deleteItemCategory($id)
    {
        ItemCategory::findOrFail($id)->delete();
        return redirect()->route('admin.item-categories.view')->with('success', 'Category deleted.');
    }

    // ─── Bills & Purchases ────────────────────────────────────────────────────

    public function viewBills(Request $request)
    {
        $query = Bill::with('customer', 'item');

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        $bills = $query->orderBy('Date', 'desc')->paginate(15);

        return view('admin.bill.view', compact('bills'));
    }

    public function updateBillStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:0,1']);
        Bill::findOrFail($id)->update(['Status' => $request->status]);
        return redirect()->back()->with('success', 'Bill status updated.');
    }

    public function viewPurchases(Request $request)
    {
        $query = Purchase::with('customer', 'item');

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        $purchases = $query->orderBy('Date', 'desc')->paginate(15);

        return view('admin.purchase.view', compact('purchases'));
    }

    public function updatePurchaseStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:0,1']);
        Purchase::findOrFail($id)->update(['Status' => $request->status]);
        return redirect()->back()->with('success', 'Purchase status updated.');
    }
}
