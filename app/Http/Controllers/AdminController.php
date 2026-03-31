<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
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
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Admin Home/Dashboard
    public function home()
    {
        $totalCustomers = User::whereHas('loginCredentials', function($q) {
            $q->where('Role_id', 1);
        })->count();
        
        $totalStaff = User::whereHas('loginCredentials', function($q) {
            $q->where('Role_id', 2);
        })->count();
        
        $totalAppointments = Appointment::count();
        $totalBills = Bill::sum('Total_amount') ?? 0;
        
        return view('admin.home', compact('totalCustomers', 'totalStaff', 'totalAppointments', 'totalBills'));
    }

    // Customer Management
    public function viewCustomers()
    {
        $customers = User::whereHas('loginCredentials', function($q) {
            $q->where('Role_id', 1);
        })->paginate(10);
        
        return view('admin.customer.view', compact('customers'));
    }

    public function approveCustomer($id)
    {
        $customer = User::find($id);
        if ($customer) {
            $customer->update(['Status' => 1]);
            return redirect()->back()->with('success', 'Customer approved');
        }
        return redirect()->back()->with('error', 'Customer not found');
    }

    public function deleteCustomer($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('success', 'Customer deleted');
    }

    // Staff Management
    public function viewStaff()
    {
        $staff = User::whereHas('loginCredentials', function($q) {
            $q->where('Role_id', 2);
        })->with('staffDetails')->paginate(10);
        
        return view('admin.staff.view', compact('staff'));
    }

    public function addStaffForm()
    {
        $categories = ServiceCategory::all();
        return view('admin.staff.add', compact('categories'));
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'fname' => 'required|string|max:50',
            'lname' => 'required|string|max:50',
            'email' => 'required|email|unique:tbl_registration,Email',
            'password' => 'required|string|min:6',
            'mobile' => 'required|string|max:15',
            'gender' => 'required|in:Male,Female',
            'category' => 'required|exists:tbl_service_category,Cat_id',
            'qualification' => 'required|string|max:50',
            'university' => 'required|string|max:50',
            'year_of_pass' => 'required|integer',
            'experience' => 'required|string|max:10',
        ]);

        // Placeholder for full implementation
        return redirect()->route('admin.staff.view')->with('success', 'Staff added successfully');
    }

    public function editStaffForm($id)
    {
        $staff = User::find($id);
        $categories = ServiceCategory::all();
        return view('admin.staff.edit', compact('staff', 'categories'));
    }

    public function updateStaff(Request $request, $id)
    {
        // Placeholder for full implementation
        return redirect()->route('admin.staff.view')->with('success', 'Staff updated successfully');
    }

    public function deleteStaff($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('success', 'Staff deleted');
    }

    // Leave Management
    public function viewLeaves()
    {
        $leaves = Leave::with('user')->paginate(10);
        return view('admin.leave.view', compact('leaves'));
    }

    public function approveLeave($id)
    {
        Leave::find($id)->update(['Status' => 'approved']);
        return redirect()->back()->with('success', 'Leave approved');
    }

    public function rejectLeave($id)
    {
        Leave::find($id)->update(['Status' => 'rejected']);
        return redirect()->back()->with('success', 'Leave rejected');
    }

    // Appointment Management
    public function viewAppointments()
    {
        $appointments = Appointment::with('customer', 'staff', 'serviceCategory')->paginate(10);
        return view('admin.appointment.view', compact('appointments'));
    }

    public function approveAppointment($id)
    {
        Appointment::find($id)->update(['Status' => 2]); // 2 = Confirmed
        return redirect()->back()->with('success', 'Appointment approved');
    }

    // Feedback Management
    public function viewFeedback()
    {
        $feedback = Feedback::with('user')->paginate(10);
        return view('admin.feedback.view', compact('feedback'));
    }

    public function deleteFeedback($id)
    {
        Feedback::find($id)->delete();
        return redirect()->back()->with('success', 'Feedback deleted');
    }

    // Services Management
    public function viewServices()
    {
        $services = ServiceSubcategory::with('serviceCategory')->paginate(10);
        return view('admin.service.view', compact('services'));
    }

    public function addServiceForm()
    {
        $categories = ServiceCategory::all();
        return view('admin.service.add', compact('categories'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:50',
            'category' => 'required|exists:tbl_service_category,Cat_id',
            'price' => 'required|integer',
        ]);

        ServiceSubcategory::create([
            'ser_cat_name' => $request->service_name,
            'Cat_id' => $request->category,
            'ser_cat_price' => $request->price,
            'status' => 1,
        ]);

        return redirect()->route('admin.services.view')->with('success', 'Service added successfully');
    }

    public function editServiceForm($id)
    {
        $service = ServiceSubcategory::find($id);
        $categories = ServiceCategory::all();
        return view('admin.service.edit', compact('service', 'categories'));
    }

    public function updateService(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:50',
            'category' => 'required|exists:tbl_service_category,Cat_id',
            'price' => 'required|integer',
        ]);

        ServiceSubcategory::find($id)->update([
            'ser_cat_name' => $request->service_name,
            'Cat_id' => $request->category,
            'ser_cat_price' => $request->price,
        ]);

        return redirect()->route('admin.services.view')->with('success', 'Service updated successfully');
    }

    public function deleteService($id)
    {
        ServiceSubcategory::find($id)->delete();
        return redirect()->back()->with('success', 'Service deleted');
    }

    // Items Management
    public function viewItems()
    {
        $items = Item::with('brand', 'category')->paginate(10);
        return view('admin.item.view', compact('items'));
    }

    public function addItemForm()
    {
        $brands = Brand::all();
        $categories = ItemCategory::all();
        return view('admin.item.add', compact('brands', 'categories'));
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:50',
            'brand' => 'required|exists:tbl_brand,Brand_id',
            'category' => 'required|exists:tbl_item_category,Item_Cat_id',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = 'default.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        Item::create([
            'Item_name' => $request->item_name,
            'Brand_id' => $request->brand,
            'Item_Cat_id' => $request->category,
            'Item_price' => $request->price,
            'Item_stock' => $request->stock,
            'Item_image' => $imagePath,
            'status' => 1,
        ]);

        return redirect()->route('admin.items.view')->with('success', 'Item added successfully');
    }

    public function editItemForm($id)
    {
        $item = Item::find($id);
        $brands = Brand::all();
        $categories = ItemCategory::all();
        return view('admin.item.edit', compact('item', 'brands', 'categories'));
    }

    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'item_name' => 'required|string|max:50',
            'brand' => 'required|exists:tbl_brand,Brand_id',
            'category' => 'required|exists:tbl_item_category,Item_Cat_id',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        Item::find($id)->update([
            'Item_name' => $request->item_name,
            'Brand_id' => $request->brand,
            'Item_Cat_id' => $request->category,
            'Item_price' => $request->price,
            'Item_stock' => $request->stock,
        ]);

        return redirect()->route('admin.items.view')->with('success', 'Item updated successfully');
    }

    public function deleteItem($id)
    {
        Item::find($id)->delete();
        return redirect()->back()->with('success', 'Item deleted');
    }

    // Brands Management
    public function viewBrands()
    {
        $brands = Brand::paginate(10);
        return view('admin.brand.view', compact('brands'));
    }

    public function addBrandForm()
    {
        return view('admin.brand.add');
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|string|max:20|unique:tbl_brand,Brand_name',
        ]);

        Brand::create([
            'Brand_name' => $request->brand_name,
            'Status' => 1,
        ]);

        return redirect()->route('admin.brands.view')->with('success', 'Brand added successfully');
    }

    public function editBrandForm($id)
    {
        $brand = Brand::find($id);
        return view('admin.brand.edit', compact('brand'));
    }

    public function updateBrand(Request $request, $id)
    {
        $request->validate([
            'brand_name' => 'required|string|max:20',
        ]);

        Brand::find($id)->update([
            'Brand_name' => $request->brand_name,
        ]);

        return redirect()->route('admin.brands.view')->with('success', 'Brand updated successfully');
    }

    public function deleteBrand($id)
    {
        Brand::find($id)->delete();
        return redirect()->back()->with('success', 'Brand deleted');
    }

    // Bills & Transactions
    public function viewBills()
    {
        $bills = Bill::with('customer', 'item')->paginate(10);
        return view('admin.bill.view', compact('bills'));
    }

    public function viewTransactions()
    {
        $transactions = Purchase::with('customer', 'item')->paginate(10);
        return view('admin.transaction.view', compact('transactions'));
    }
}
