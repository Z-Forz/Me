<?php
namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Contact;

class ContactForm extends Component
{
    public $name, $email, $message;

    public function submit()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ]);

        session()->flash('success', 'Message sent!');
    }

    public function render()
    {
        return view('livewire.user.contact-form');
    }
}