<x-app-layout>

<div class="tasks-page">

    {{-- HEADER --}}
    <div class="tasks-header">

        <div>

            <p class="tasks-small">
                PRODUCTIVITY MANAGEMENT
            </p>

            <h1>
                Tasks Workspace
            </h1>

            <p class="tasks-desc">
                Organize your assignments, projects, and productivity workflow
                with modern intelligent task systems.
            </p>

        </div>

        <a href="#" class="add-task-btn">

            + Add Task

        </a>

    </div>

    {{-- STATS --}}
    <div class="task-stats">

        <div class="task-stat-card blue">

            <span>📚</span>

            <h2>
                {{ \App\Models\Task::count() }}
            </h2>

            <p>Total Tasks</p>

        </div>

        <div class="task-stat-card yellow">

            <span>🕒</span>

            <h2>
                {{ \App\Models\Task::where('status','pending')->count() }}
            </h2>

            <p>Pending</p>

        </div>

        <div class="task-stat-card cyan">

            <span>🚀</span>

            <h2>
                {{ \App\Models\Task::where('status','progress')->count() }}
            </h2>

            <p>Progress</p>

        </div>

        <div class="task-stat-card green">

            <span>✅</span>

            <h2>
                {{ \App\Models\Task::where('status','completed')->count() }}
            </h2>

            <p>Completed</p>

        </div>

    </div>

    {{-- TASKS --}}
    <div class="tasks-wrapper">

        @foreach(\App\Models\Task::latest()->get() as $task)

            <div class="task-card">

                <div class="task-top">

                    <div>

                        <h2>
                            {{ $task->title }}
                        </h2>

                        <p>
                            {{ $task->description }}
                        </p>

                    </div>

                    <div class="task-badges">

                        {{-- PRIORITY --}}
                        @if($task->priority == 'high')

                            <span class="priority high">
                                High
                            </span>

                        @elseif($task->priority == 'medium')

                            <span class="priority medium">
                                Medium
                            </span>

                        @else

                            <span class="priority low">
                                Low
                            </span>

                        @endif

                        {{-- STATUS --}}
                        @if($task->status == 'pending')

                            <span class="status pending">
                                Pending
                            </span>

                        @elseif($task->status == 'progress')

                            <span class="status progress">
                                Progress
                            </span>

                        @else

                            <span class="status completed">
                                Completed
                            </span>

                        @endif

                    </div>

                </div>

                {{-- UPDATE STATUS --}}
               <form
    action="/tasks/{{ $task->id }}/status"
    method="POST"
    class="status-form"
>

    @csrf
    @method('PATCH')

    <select
        name="status"
        onchange="this.form.submit()"
    >

        <option
            value="pending"
            {{ $task->status == 'pending' ? 'selected' : '' }}
        >
            Pending
        </option>

        <option
            value="progress"
            {{ $task->status == 'progress' ? 'selected' : '' }}
        >
            Progress
        </option>

        <option
            value="completed"
            {{ $task->status == 'completed' ? 'selected' : '' }}
        >
            Completed
        </option>

    </select>

</form>
            </div>

        @endforeach

    </div>

</div>

<style>

.tasks-page {

    min-height: 100vh;

    padding: 140px 8%;

    background:
        linear-gradient(
            135deg,
            #f8fbff 0%,
            #eef4ff 50%,
            #f5f7fb 100%
        );
}

/* HEADER */

.tasks-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 60px;

    gap: 40px;
}

.tasks-small {

    color: #3b82f6;

    letter-spacing: 4px;

    margin-bottom: 20px;

    font-weight: 700;
}

.tasks-header h1 {

    font-size: 65px;

    color: #0f172a;

    margin-bottom: 20px;
}

.tasks-desc {

    color: #64748b;

    max-width: 700px;

    line-height: 1.8;

    font-size: 18px;
}

/* BUTTON */

.add-task-btn {

    padding: 18px 35px;

    border-radius: 20px;

    background:
        linear-gradient(
            to right,
            #3b82f6,
            #60a5fa
        );

    color: white;

    text-decoration: none;

    font-weight: 700;

    box-shadow:
        0 10px 30px rgba(59,130,246,0.2);

    transition: 0.3s ease;
}

.add-task-btn:hover {

    transform:
        translateY(-4px);
}

/* STATS */

.task-stats {

    display: grid;

    grid-template-columns:
        repeat(4,1fr);

    gap: 25px;

    margin-bottom: 60px;
}

.task-stat-card {

    background:
        rgba(255,255,255,0.8);

    border-radius: 30px;

    padding: 35px;

    backdrop-filter: blur(20px);

    box-shadow:
        0 10px 40px rgba(0,0,0,0.05);

    transition: 0.4s ease;
}

.task-stat-card:hover {

    transform:
        translateY(-8px);
}

.task-stat-card span {

    font-size: 40px;
}

.task-stat-card h2 {

    font-size: 50px;

    margin: 15px 0;

    color: #0f172a;
}

.task-stat-card p {

    color: #64748b;
}

/* COLORS */

.blue {
    border-top: 5px solid #3b82f6;
}

.yellow {
    border-top: 5px solid #f59e0b;
}

.cyan {
    border-top: 5px solid #06b6d4;
}

.green {
    border-top: 5px solid #22c55e;
}

/* TASK CARD */

.task-card {

    background:
        rgba(255,255,255,0.85);

    border-radius: 32px;

    padding: 35px;

    margin-bottom: 25px;

    border:
        1px solid rgba(59,130,246,0.08);

    backdrop-filter: blur(20px);

    box-shadow:
        0 10px 40px rgba(0,0,0,0.04);

    transition: 0.4s ease;
}

.task-card:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 20px 50px rgba(59,130,246,0.08);
}

.task-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 30px;

    margin-bottom: 30px;
}

.task-card h2 {

    font-size: 32px;

    color: #0f172a;

    margin-bottom: 15px;
}

.task-card p {

    color: #64748b;

    line-height: 1.7;
}

/* BADGES */

.task-badges {

    display: flex;

    gap: 12px;

    flex-wrap: wrap;
}

.priority,
.status {

    padding: 10px 20px;

    border-radius: 999px;

    font-size: 14px;

    font-weight: 700;
}

/* PRIORITY */

.high {

    background: #fee2e2;

    color: #dc2626;
}

.medium {

    background: #fef3c7;

    color: #d97706;
}

.low {

    background: #dcfce7;

    color: #16a34a;
}

/* STATUS */

.pending {

    background: #e0f2fe;

    color: #0284c7;
}

.progress {

    background: #ede9fe;

    color: #7c3aed;
}

.completed {

    background: #dcfce7;

    color: #16a34a;
}

/* FORM */

.status-form select {

    width: 100%;

    padding: 16px 20px;

    border-radius: 18px;

    border:
        1px solid #cbd5e1;

    background: white;

    outline: none;

    font-size: 15px;

    transition: 0.3s ease;
}

.status-form select:focus {

    border-color: #3b82f6;

    box-shadow:
        0 0 0 4px rgba(59,130,246,0.1);
}

/* RESPONSIVE */

@media(max-width:1100px){

    .task-stats {

        grid-template-columns:
            repeat(2,1fr);
    }

    .tasks-header {

        flex-direction: column;

        align-items: start;
    }

}

@media(max-width:768px){

    .tasks-page {

        padding: 120px 6%;
    }

    .task-stats {

        grid-template-columns: 1fr;
    }

    .tasks-header h1 {

        font-size: 45px;
    }

    .task-top {

        flex-direction: column;

        align-items: start;
    }

}

</style>

</x-app-layout>