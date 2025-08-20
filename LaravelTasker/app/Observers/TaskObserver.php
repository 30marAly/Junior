<?php

namespace App\Observers;

use App\Models\Task;

use App\Notifications\TaskChangedNotification; 


class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        //

        $task->user->notify(new TaskChangedNotification('created', $task));
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        //
        $task->user->notify(new TaskChangedNotification('updated', $task));
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
        $task->user->notify(new TaskChangedNotification('deleted', $task));
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
