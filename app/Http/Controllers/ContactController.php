<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Auth::user()->contacts()->with('contactUser')->get();
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15'
        ]);

        $user = Auth::user();
        $contactUser = User::where('phone', $request->phone)->first();

        if (!$contactUser) {
            return back()->with('error', 'لم يتم العثور على مستخدم بهذا الرقم.');
        }

        if ($user->id == $contactUser->id) {
            return back()->with('error', 'لا يمكنك إضافة نفسك.');
        }

        $existingContact = Contact::where('user_id', $user->id)
                                ->where('contact_id', $contactUser->id)
                                ->first();

        if ($existingContact) {
            return back()->with('error', 'هذا المستخدم مضاف بالفعل.');
        }

        Contact::create([
            'user_id' => $user->id,
            'contact_id' => $contactUser->id,
            'name' => $contactUser->name,
            'status' => 'accepted'
        ]);

        return redirect()->route('contacts.index')->with('success', 'تم إضافة المستخدم إلى جهات الاتصال.');
    }

    public function destroy(Contact $contact)
    {
        // Sadece kendi contact'ını silebilsin
        if ($contact->user_id !== Auth::id()) {
            return back()->with('error', 'غير مصرح بهذا الإجراء.');
        }

        $contact->delete();
        return back()->with('success', 'تم حذف جهة الاتصال.');
    }

    // Yeni metodlar - Auto added contacts yönetimi
    public function acceptAutoAdded(Contact $contact)
    {
        // Sadece kendi auto_added contact'ını kabul edebilsin
        if ($contact->user_id !== Auth::id() || $contact->status !== 'auto_added') {
            return back()->with('error', 'غير مصرح بهذا الإجراء.');
        }

        $contact->update(['status' => 'accepted']);

        return back()->with('success', 'تم قبول جهة الاتصال بنجاح.');
    }

    public function blockAutoAdded(Contact $contact)
    {
        // Sadece kendi auto_added contact'ını engelleyebilsin
        if ($contact->user_id !== Auth::id() || $contact->status !== 'auto_added') {
            return back()->with('error', 'غير مصرح بهذا الإجراء.');
        }

        $contact->update(['status' => 'blocked']);

        return back()->with('success', 'تم حظر المستخدم بنجاح.');
    }

    public function removeAutoAdded(Contact $contact)
    {
        // Sadece kendi auto_added contact'ını silebilsin
        if ($contact->user_id !== Auth::id() || $contact->status !== 'auto_added') {
            return back()->with('error', 'غير مصرح بهذا الإجراء.');
        }

        $contact->delete();

        return back()->with('success', 'تم إزالة جهة الاتصال بنجاح.');
    }
}
