<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use App\Models\Appointment;
use App\Models\ServiceCategory;
use App\Models\Leave;
use App\Models\Feedback;
use App\Models\Item;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function home()
    {
        $staffId = session('user_id');
        $todayAppointments = Appointment::where('Staff_id', $staffId)
            ->where('Date', now()->format('Y-m-d'))
            ->count();
        $totalAppointments = Appointment::where('Staff_id', $staffId)->count();
        $pendingLeaves = Leave::where('Reg_id', $staffId)
            ->where('Status', 'pending')
            ->count();
        
        return view('staff.home', compact('todayAppointments', 'totalAppointments', 'pendingLeaves'));
    }

    public function viewProfile()
    {
        $user = User::with('staffDetails.category')->find(session('user_id'));
        return view('staff.profile.view', compact('user'));
    }

    public function editProfileForm()
    {
        $user = User::with('staffDetails.category')->find(session('user_id'));
        return view('staff.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate(['fname' => 'required', 'lname' => 'required', 'mobile' => 'required']);
        User::find(session('user_id'))->update([
            'F_name' => $request->fname,
            'L_name' => $request->lname,
            'Mobile' => $request->mobile,
        ]);
        return redirect()->route('staff.profile.view')->with('success', 'Profile updated');
    }

    public function changePasswordForm()
    {
        return view('staff.password.change');
    }

    public function changePassword(Request $request)
    {
        $request->validate(['old_password' => 'required', 'password' => 'required|confirmed']);
        return redirect()->back()->with('success', 'Password changed');
    }

    public function viewAppointments()
    {
        $staffId = session('user_id');
        $appointments = Appointment::where('Staff_id', $staffId)
            ->with('customer', 'serviceCategory', 'serviceSubcategory')
            ->orderBy('Date', 'asc')
            ->orderBy('Time', 'asc')
            ->paginate(15);
        return view('staff.appointment.view', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|integer|between:1,5']);
        Appointment::find($id)->update(['Status' => $request->status]);
        return redirect()->back()->with('success', 'Appointment status updated');
    }

    public function viewServices()
    {
        $staff = Staff::with('category')->find(User::find(session('user_id'))->staffDetails()->first()->Detail_id ?? null);
        $services = ServiceCategory::with('serviceSubcategories')->get();
        return view('staff.service.view', compact('services', 'staff'));
    }

    public function viewLeaves()
    {
        $leaves = Leave::where('Reg_id', session('user_id'))
            ->orderBy('Date', 'desc')
            ->paginate(10);
        return view('staff.leave.view', compact('leaves'));
    }

    public function applyLeaveForm()
    {
        return view('staff.leave.apply');
    }

    public function storeLeave(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after:today',
            'reason' => 'required|string|max:70',
        ]);

        Leave::create([
            'Reg_id' => session('user_id'),
            'Section' => 'Staff',
            'Date' => $request->date,
            'Reason' => $request->reason,
            'Status' => 'pending',
        ]);

        return redirect()->route('staff.leaves.view')->with('success', 'Leave request submitted');
    }

    public function deleteLeave($id)
    {
        Leave::find($id)->delete();
        return redirect()->back()->with('success', 'Leave request deleted');
    }

    public function viewFeedback()
    {
        $feedback = Feedback::where('Reg_id', session('user_id'))
            ->paginate(10);
        return view('staff.feedback.view', compact('feedback'));
    }

    public function editFeedbackForm($id)
    {
        $feedback = Feedback::find($id);
        return view('staff.feedback.edit', compact('feedback'));
    }

    public function updateFeedback(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:100']);
        Feedback::find($id)->update(['Feed_msg' => $request->message]);
        return redirect()->route('staff.feedback.view')->with('success', 'Feedback updated');
    }

    public function viewItems()
    {
        $items = Item::with('brand', 'category')->paginate(12);
        return view('staff.item.view', compact('items'));
    }
}
