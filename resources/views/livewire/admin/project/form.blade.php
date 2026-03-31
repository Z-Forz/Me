<div class="max-w-xl space-y-4">

    <input type="text" wire:model="title"
        class="w-full border p-2 rounded"
        placeholder="Title">

    <textarea wire:model="description"
        class="w-full border p-2 rounded"
        placeholder="Description"></textarea>

    <input type="text" wire:model="link"
        class="w-full border p-2 rounded"
        placeholder="Link">

    <input type="file" wire:model="image">

    @if ($image)
        <img src="{{ $image->temporaryUrl() }}" class="w-32 mt-2">
    @elseif ($oldImage)
        <img src="{{ asset('storage/'.$oldImage) }}" class="w-32 mt-2">
    @endif

    <button wire:click="save"
        class="bg-green-500 text-white px-4 py-2 rounded">
        Save
    </button>

</div>