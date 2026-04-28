@extends('layouts.admin')

@section('content')
<div class="fade-in">

    {{-- HEADER --}}
    <header class="mb-10 flex justify-between items-center">

        <div>
            <p class="text-moss-green font-semibold text-sm uppercase tracking-widest mb-2">
                Operations
            </p>

            <h2 class="text-4xl font-bold text-forest-deep">
                Maintenance Tasks
            </h2>
        </div>

        <button onclick="openTaskModal()" class="btn-main">
            <i class="fas fa-plus mr-2"></i> Add Task
        </button>

    </header>



    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500 font-bold">
                Total Tasks
            </p>

            <h3 id="totalTasks"
                class="text-3xl font-black text-forest-deep mt-2">
                0
            </h3>
        </div>

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500 font-bold">
                Pending
            </p>

            <h3 id="pendingTasks"
                class="text-3xl font-black text-yellow-600 mt-2">
                0
            </h3>
        </div>

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500 font-bold">
                Completed
            </p>

            <h3 id="doneTasks"
                class="text-3xl font-black text-green-600 mt-2">
                0
            </h3>
        </div>

    </div>



    {{-- TASK LIST --}}
    <div id="taskContainer" class="space-y-4"></div>

</div>



{{-- MODAL --}}
<div id="taskModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-3xl p-8 w-full max-w-2xl">

        <div class="flex justify-between items-center mb-6">

            <h3 id="modalTitle"
                class="text-2xl font-bold text-forest-deep">
                Add Task
            </h3>

            <button onclick="closeTaskModal()"
                class="text-gray-500 text-xl">
                <i class="fas fa-times"></i>
            </button>

        </div>


        <form id="taskForm" class="grid grid-cols-2 gap-4">

            <input type="text" id="title"
                placeholder="Task Title"
                class="border rounded-xl px-4 py-3 col-span-2"
                required>

            <input type="text" id="property"
                placeholder="Property Name"
                class="border rounded-xl px-4 py-3"
                required>

            <input type="text" id="unit"
                placeholder="Unit Number"
                class="border rounded-xl px-4 py-3">

            <input type="text" id="reported_by"
                placeholder="Reported By"
                class="border rounded-xl px-4 py-3">

            <input type="text" id="staff"
                placeholder="Assigned Staff"
                class="border rounded-xl px-4 py-3">

            <select id="priority"
                class="border rounded-xl px-4 py-3">

                <option>Urgent</option>
                <option>Medium</option>
                <option>Low</option>

            </select>

            <select id="status"
                class="border rounded-xl px-4 py-3">

                <option>Pending</option>
                <option>In Progress</option>
                <option>Completed</option>

            </select>

            <textarea id="notes"
                placeholder="Notes"
                class="border rounded-xl px-4 py-3 col-span-2"></textarea>

            <button type="submit"
                class="btn-main col-span-2">
                Save Task
            </button>

        </form>

    </div>
</div>



<script>

let tasks = JSON.parse(localStorage.getItem('tasks')) || [];
let editId = null;


/* SAVE */
function saveTasks(){
    localStorage.setItem('tasks', JSON.stringify(tasks));
}


/* MODAL */
function openTaskModal(){

    editId = null;

    document.getElementById('taskForm').reset();
    document.getElementById('modalTitle').innerText = 'Add Task';

    document.getElementById('taskModal').classList.remove('hidden');
    document.getElementById('taskModal').classList.add('flex');
}

function closeTaskModal(){

    document.getElementById('taskModal').classList.add('hidden');
    document.getElementById('taskModal').classList.remove('flex');
}


/* COLORS */
function priorityColor(priority){

    if(priority === 'Urgent')
        return 'text-red-600 bg-red-50';

    if(priority === 'Medium')
        return 'text-yellow-700 bg-yellow-50';

    return 'text-green-700 bg-green-50';
}


/* ICON */
function taskIcon(title){

    title = title.toLowerCase();

    if(title.includes('sink') || title.includes('water'))
        return 'fa-faucet';

    if(title.includes('electric'))
        return 'fa-bolt';

    if(title.includes('door'))
        return 'fa-door-open';

    return 'fa-screwdriver-wrench';
}


/* RENDER */
function renderTasks(){

    let box = document.getElementById('taskContainer');
    box.innerHTML = '';

    let pending = 0;
    let done = 0;

    if(tasks.length === 0){

        box.innerHTML = `
        <div class="bg-white p-10 rounded-3xl text-center text-gray-500">
            No maintenance tasks found.
        </div>
        `;

    }else{

        tasks.forEach(t => {

            if(t.status === 'Completed'){
                done++;
            }else{
                pending++;
            }

            box.innerHTML += `
            <div class="bg-white p-6 rounded-[24px] border-l-8 border-terracotta shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">

                <div class="flex gap-4">

                    <div class="w-12 h-12 bg-terracotta/10 rounded-full flex items-center justify-center text-terracotta">
                        <i class="fas ${taskIcon(t.title)} text-xl"></i>
                    </div>

                    <div>
                        <h4 class="font-bold text-lg">
                            ${t.title}
                        </h4>

                        <p class="text-sm text-forest-deep/50">
                            ${t.property} #${t.unit} • Reported by ${t.reported_by}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Staff: ${t.staff || '-'} | ${t.status}
                        </p>
                    </div>

                </div>


                <div class="flex items-center gap-3 flex-wrap">

                    <span class="text-xs font-bold px-3 py-1 rounded-full uppercase ${priorityColor(t.priority)}">
                        ${t.priority}
                    </span>

                    <button onclick="editTask('${t.id}')"
                        class="px-3 py-2 rounded-xl bg-blue-50 text-blue-600 text-sm">
                        Edit
                    </button>

                    <button onclick="deleteTask('${t.id}')"
                        class="px-3 py-2 rounded-xl bg-red-50 text-red-600 text-sm">
                        Delete
                    </button>

                </div>

            </div>
            `;
        });
    }

    document.getElementById('totalTasks').innerText = tasks.length;
    document.getElementById('pendingTasks').innerText = pending;
    document.getElementById('doneTasks').innerText = done;
}


/* SUBMIT */
document.getElementById('taskForm').addEventListener('submit', function(e){

    e.preventDefault();

    let data = {

        id: editId ? editId : Date.now().toString(),

        title: document.getElementById('title').value,
        property: document.getElementById('property').value,
        unit: document.getElementById('unit').value,
        reported_by: document.getElementById('reported_by').value,
        staff: document.getElementById('staff').value,
        priority: document.getElementById('priority').value,
        status: document.getElementById('status').value,
        notes: document.getElementById('notes').value
    };

    if(editId){

        let index = tasks.findIndex(x => x.id == editId);
        tasks[index] = data;

    }else{
        tasks.push(data);
    }

    saveTasks();
    renderTasks();
    closeTaskModal();
});


/* DELETE */
function deleteTask(id){

    if(confirm('Delete this task?')){

        tasks = tasks.filter(x => x.id != id);

        saveTasks();
        renderTasks();
    }
}


/* EDIT */
function editTask(id){

    let t = tasks.find(x => x.id == id);
    if(!t) return;

    editId = id;

    document.getElementById('modalTitle').innerText = 'Edit Task';

    openTaskModal();

    document.getElementById('title').value = t.title;
    document.getElementById('property').value = t.property;
    document.getElementById('unit').value = t.unit;
    document.getElementById('reported_by').value = t.reported_by;
    document.getElementById('staff').value = t.staff;
    document.getElementById('priority').value = t.priority;
    document.getElementById('status').value = t.status;
    document.getElementById('notes').value = t.notes;
}


/* INIT */
renderTasks();

</script>

@endsection