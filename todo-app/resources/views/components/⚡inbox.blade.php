<?php

use Livewire\Component;
use App\Models\Task;
use Livewire\Volt;
use Livewire\Attributes\On;

new class extends Component
{
    //listen to the dispatch made by the capture component when a task is captured
    #[On('task-captured')]

    public function  refreshinbox() {
        //$this->emit('refresh-inbox');
    }

    //re-organise a task, move it from inbox to today

    public function moveToToday(Task $task) {
        $task->update(['status'=>'today']);
       // $this->dispatch('refresh-inbox');
    }

    public function with(): array {
        return [
            'tasks'=> auth()->user()->tasks()
                ->where('status', 'inbox')
                ->orderBy('position')
                ->latest()
                ->get()
        ];
    }


};
?>


<div class="bg-white rounded-lg shadow p-6 border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
        Inbox Storage
    </h2>

    <ul class="space-y-2">
        @forelse($tasks as $task)
            <li class="p-3 bg-gray-50 border border-gray-200 rounded flex justify-between items-center shadow-sm">
                <span class="text-gray-700 font-medium">{{ $task->title }}</span>
                
                <!-- Action Button to Re-organize -->
                <button wire:click="moveToToday({{ $task->id }})" 
                        class="text-xs bg-amber-100 text-amber-800 px-3 py-1 rounded hover:bg-amber-200 transition-colors font-semibold">
                    Move to Today
                </button>
            </li>
        @empty
            <li class="text-center py-6 text-gray-400 text-sm italic">
                Inbox clear. Everything is organized! 
            </li>
        @endforelse
    </ul>
</div>