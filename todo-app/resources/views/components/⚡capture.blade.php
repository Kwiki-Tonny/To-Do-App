<?php

use Livewire\Component;
use Livewire\Volt;
use Livewire\Attributes\Rule;

new class extends Component
{
    #[Rule('required|string|min:2|max:200')]
    public string $title = '';

    public function save() {
        $this->validate();

        //create the task to be saved in inbox
        auth()->user()->tasks()->create([
            'title'=>$this->title,
            'status'=>'inbox',
        ]);
        
        //broadcast that a task has been captured
        $this->dispatch('task-captured');

        //clear title input field
        $this->reset('title');
    }
};
?>

<div class="w-full">
    <form wire:submit.prevent="save">
        <div class="relative">
            <input type="text" 
                   wire:model="title" 
                   placeholder="Type a task and hit Enter to capture..." 
                   class="w-full border border-gray-300 rounded px-4 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
            
            <div wire:loading wire:target="save" class="absolute right-3 top-3 text-sm text-gray-400">
                ⚡
            </div>
        </div>
        @error('title') 
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p> 
        @enderror
    </form>
</div>