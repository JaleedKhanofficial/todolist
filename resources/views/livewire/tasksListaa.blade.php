<?php 
namespace App\Livewire\Tasks;

use Livewire\Component;
use App\Models\Task;
use Livewire\WithPagination;

class index extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $tasks = Task::query()
            ->where('title', 'like', '%' . $this->search . '%')
            ->orWhereHas('assignedUsers', function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.tasksListaa', [
            'tasks' => $tasks,
        ]);
    }

    public function delete($id)
    {
        Task::findOrFail($id)->delete();
        session()->flash('message', 'Task deleted successfully.');
    }
}

?>

<div>
    <div class="container mx-auto p-4">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Tasks List</h1>
                <p class="text-zinc-600 dark:text-zinc-300">All your assigned tasks with details.</p>
            </div>

            <div>
                <button
                    wire:navigate
                    href="{{ route('task.create') }}"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition duration-200">
                    Add Task
                </button>
            </div>
        </div>
    </div>

    <!-- 📦 CARD START -->
    <div class="bg-white dark:bg-zinc-800 rounded-2xl overflow-hidden shadow-[0_0_15px_rgba(0,0,0,0.2)] dark:shadow-[0_0_15px_rgba(255,255,255,0.10)]">
        <div class="p-4">
            <!-- Search -->
            <div class="flex justify-between mb-4">
                <div class="relative w-[250px]">
                    <input
                        wire:model.live.debounce.300ms="search"
                        type="search"
                        placeholder="Search tasks"
                        class="pl-10 pr-4 py-2 w-full border border-zinc-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-zinc-700 dark:border-zinc-600 dark:text-white" />
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        @svg('heroicon-o-magnifying-glass', 'w-5 h-5')
                    </div>
                </div>
            </div>

            <hr class="border-t border-zinc-300 dark:border-zinc-600 mb-4" />

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-zinc-500 dark:text-zinc-400">
                    <thead class="text-xs text-zinc-700 uppercase bg-zinc-50 dark:bg-zinc-800 dark:text-gray-400">
                        <tr>
                            <th class="px-4 py-2">Actions</th>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Title</th>
                            <th class="px-4 py-3">Assigned To</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Due Date</th>
                            <th class="px-4 py-3">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($this->tasks as $task)
                            <tr class="bg-white dark:bg-zinc-800 border-b dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700">
                                <!-- Actions -->
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                            class="inline-block px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 dark:bg-blue-500">
                                            Edit
                                        </a>
                                        <button wire:click.prevent="delete({{ $task->id }})"
                                            class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700">
                                            Delete
                                        </button>
                                    </div>
                                </td>

                                <!-- Columns -->
                                <td class="px-4 py-3">{{ $task->id }}</td>
                                <td class="px-4 py-3">{{ $task->title }}</td>
                                <td class="px-4 py-3">
                                    @foreach ($task->assignedUsers as $user)
                                        <span class="inline-block bg-zinc-200 dark:bg-zinc-700 text-zinc-800 dark:text-white px-2 py-0.5 rounded text-xs">
                                            {{ $user->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-xs {{ $task->status === 'completed' ? 'bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-100' : 'bg-yellow-200 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $task->due_date?->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $task->created_at?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 mb-2">
                {{ $this->tasks->links() }}
            </div>
        </div>
    </div>
    <!-- 📦 CARD END -->
</div>
