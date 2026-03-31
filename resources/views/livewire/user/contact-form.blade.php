<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow space-y-4">

    <input type="text" wire:model="name"
        placeholder="Name"
        class="w-full border p-2 rounded">

    <input type="email" wire:model="email"
        placeholder="Email"
        class="w-full border p-2 rounded">

    <textarea wire:model="message"
        placeholder="Message"
        class="w-full border p-2 rounded"></textarea>

    <button wire:click="submit"
        class="bg-blue-500 text-white px-4 py-2 rounded">
        Send Message
    </button>

    @if (session()->has('success'))
        <p class="text-green-500">{{ session('success') }}</p>
    @endif
</div>