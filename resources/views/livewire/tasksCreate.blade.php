<?php

use App\Models\User;
use Livewire\Volt\Component;
use Livewire\Attributes\Computed;
use App\Models\Task;

new class extends Component {
    //
    public bool $editMode = false;
    public $title;
    public $description;
    public $status = 0;
    public $due_date;
    public $category;
    public $priority;
    public $asigned_to = [];



    #[computed]
    public function getUser()
    {
        return User::get();
        // dd(User::all());
    }

    public function mount($task = null)
    {
        if ($task) {
            $this->editMode = true;
            $this->title = $task->title;
            $this->description = $task->description;
            $this->status = $task->status;
            $this->due_date = $task->due_date;
            $this->category = $task->category;
            $this->priority = $task->priority;
            $this->asigned_to = explode(',', $task->asigned_to);
        }
    }

    public function createTask()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'due_date' => 'nullable|date',
            'category' => 'nullable|string|max:100',
            'priority' => 'nullable|string|in:low,medium,high',
            'asigned_to' => 'array',

        ]);
        // dd($this->asigned_to);
        $task = Task::Create(
            [
                'title' => $this->title,
                'description' => $this->description,
                'status' => $this->status,
                'due_date' => $this->due_date,
                'category' => $this->category,
                'priority' => $this->priority,
                'asigned_to' => implode(',', $this->asigned_to),
            ]
        );

        session()->flash('success', $this->editMode ? 'Task updated successfully!' : 'Task created successfully!');
        // $this->resetForm();
    }
}; ?>

<div>
    <!-- Select2 & jQuery CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <div class="min-h-screen bg-zinc-100 dark:bg-zinc-900 flex items-center justify-center p-4">
        <!-- 📦 Modern Card -->
        <div class="w-full max-w-md bg-white dark:bg-zinc-800 rounded-2xl 
                shadow-[0_8px_20px_rgba(0,0,0,0.12),0_4px_8px_rgba(0,0,0,0.06)]
                dark:shadow-[0_8px_20px_rgba(0,0,0,0.4),0_4px_8px_rgba(0,0,0,0.25)]
                overflow-hidden">
            <div class="p-6">

                <!-- ✅ Success Message -->
                @if (session('success'))
                <div class="mb-4 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 px-4 py-2 rounded-lg font-medium">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Header -->
                <h1 class="text-2xl font-bold mb-6 text-zinc-900 dark:text-zinc-100">
                    {{ $editMode ? 'Edit Task' : 'Add New Task' }}
                </h1>

                <!-- Form -->
                <form wire:submit.prevent class="space-y-5">

                    <!-- Field Component Style -->
                    @php
                    $inputClass = "w-full px-4 py-3 border border-zinc-300 dark:border-zinc-600 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-blue-500
                    dark:bg-zinc-700 dark:text-white placeholder-zinc-400 dark:placeholder-zinc-500
                    transition";
                    $labelClass = "block mb-1 font-medium text-sm text-zinc-700 dark:text-zinc-300";
                    @endphp

                    <!-- Title -->
                    <div>
                        <label class="{{ $labelClass }}">Task Title</label>
                        <input type="text" wire:model="title" class="{{ $inputClass }}" placeholder="Enter task title" />
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="{{ $labelClass }}">Description</label>
                        <textarea wire:model="description" rows="4" class="{{ $inputClass }}" placeholder="Optional task details..."></textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="{{ $labelClass }}">Category</label>
                        <input type="text" wire:model="category" class="{{ $inputClass }}" placeholder="Work, Personal, etc." />
                        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Priority -->
                    <div>
                        <label class="{{ $labelClass }}">Priority</label>
                        <select wire:model="priority" class="{{ $inputClass }}">

                            <option value="">Select priority</option>

                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        @error('priority') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label class="{{ $labelClass }}">Due Date</label>
                        <input type="date" wire:model="due_date" class="{{ $inputClass }}" />
                        @error('due_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Select2 Example</label>
                        <select id="abc" wire:model="asigned_to" multiple class="js-example-placeholder-single js-states w-full" multiple="multiple" style="width: 100%">
                            @if (!empty($this->getUser))
                            @foreach ($this->getUser as $user)
                            <option value="{{ $user->id }}" class="{{ $inputClass }}">{{ $user->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
            </div>

            <!-- Custom style to make Select2 match Tailwind input -->
            <style>
                .select2-container--default .select2-selection--single {
                    padding: 0.75rem 1rem;
                    border: 1px solid #d4d4d8;
                    /* zinc-300 */
                    border-radius: 0.5rem;
                    background-color: #fff;
                    color: #18181b;
                    transition: border-color 0.2s;
                    min-height: 44px;
                    display: flex;
                    align-items: center;
                }

                .dark .select2-container--default .select2-selection--single {
                    background-color: #3f3f46;
                    color: #fff;
                    border-color: #52525b;
                }

                .select2-container--default .select2-selection--single .select2-selection__rendered {
                    color: #374151;
                    line-height: 2.25rem;
                }

                .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
                    color: #fff;
                }

                .select2-container--default .select2-selection--single .select2-selection__arrow {
                    height: 100%;
                    right: 10px;
                }

                .select2-dropdown {
                    background-color: #fff;
                    color: #18181b;
                    border: 1px solid #d4d4d8;
                    border-radius: 0.5rem;
                }

                .dark .select2-dropdown {
                    background-color: #3f3f46;
                    color: #fff;
                    border-color: #52525b;
                }
            </style>


            <!-- Status -->
            @if($editMode)
            <div>
                <label class="{{ $labelClass }}">Status</label>
                <select wire:model="status" class="{{ $inputClass }}">
                    <option value="0">Incomplete</option>
                    <option value="1">Complete</option>
                </select>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            @endif

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button wire:click="createTask"
                    class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 
                               dark:bg-blue-500 dark:hover:bg-blue-600 font-medium transition">
                    {{ $editMode ? 'Update Task' : 'Save Task' }}
                </button>
                <button type="button" wire:click="resetForm"
                    class="flex-1 bg-zinc-200 text-zinc-800 px-4 py-3 rounded-lg hover:bg-zinc-300 
                               dark:bg-zinc-700 dark:text-zinc-100 dark:hover:bg-zinc-600 font-medium transition">
                    Reset
                </button>
            </div>

            </form>
        </div>
    </div>
</div>



<!-- jQuery and Select2 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function initSelect2() {
        $(".js-example-placeholder-single").select2({
            placeholder: "Select a state",
            allowClear: true
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
        Select2();
        $('#abc').on('change', function(e) {
            let data = $(this).val();
            @this.set('asigned_to', data);
        });
        Livewire.on('refreshSelect2', () => {
            @('#abc').Select2();
        });
    });
    document.addEventListener('livewire:load', function() {
        Livewire.hook('message.processed', (message, component) => {
            initSelect2();
        });
    });
</script>