<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <div class="container mt-5">
        <div id="alertBox" class="alert alert-danger alert-dismissible fade show d-none" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <h3>Task Management</h3>
            <button class="btn btn-primary" id="addTaskBtn">Add Task</button>
        </div>

        <table id="taskTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>

    </div>

    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Task Form</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <span class="error"></span>
                    <form id="taskForm">

                        <input type="hidden" id="task_id">

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" id="title" class="form-control" placeholder="Enter title">
                            <span class="text-danger error" id="error-title"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" id="description" class="form-control" placeholder="Enter description">
                            <span class="text-danger error" id="error-description"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select id="priority" class="form-control">
                                <option value="">Select Priority</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                            <span class="text-danger error" id="error-priority"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select id="status" class="form-control">
                                <option value="">Select Status</option>
                                <option value="todo">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="done">Done</option>
                            </select>
                            <span class="text-danger error" id="error-status"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" id="due_date" class="form-control">
                            <span class="text-danger error" id="error-due_date"></span>
                        </div>

                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" id="saveTaskBtn">Save</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        let table = $("#taskTable").DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            ordering : false,
            ajax: {
                url: "/api/tasks",
                method: "GET",
            },
            columns: [{
                    data: "id"
                },
                {
                    data: "title"
                },
                {
                    data: "priority"
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        return `
                            <select class="form-select form-select-sm change-status" data-id="${row.id}">
                                <option value="">Select Status</option>
                                <option value="todo" ${data === "todo" ? "selected" : ""}>To Do</option>
                                <option value="in_progress" ${data === "in_progress" ? "selected" : ""}>In Progress</option>
                                <option value="done" ${data === "done" ? "selected" : ""}>Done</option>
                            </select>
                        `;
                    }
                },
                {
                    data: "due_date"
                },
                {
                    data: null,
                    render: function(data) {
                        return `
                        <button class="btn btn-warning btn-sm editBtn" data-id="${data.id}">Edit</button>
                        <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.id}">Delete</button>
                    `;
                    }
                }
            ],
            pageLength: 10,
        });

        // Add Task
        $("#addTaskBtn").click(function() {
            $("#taskForm")[0].reset();
            $("#task_id").val("");
            $(".error").text("");
            $("#taskModal").modal("show");
        });

        // Save Task
        $("#saveTaskBtn").click(function() {

            let id = $("#task_id").val();
            let url = id ? `/api/tasks/${id}` : "/api/tasks";
            let method = id ? "PUT" : "POST";
            console.log(url, method);
            $.ajax({
                url: url,
                method: method,
                data: {
                    title: $("#title").val(),
                    description: $("#description").val(),
                    priority: $("#priority").val(),
                    status: $("#status").val(),
                    due_date: $("#due_date").val(),
                },
                success: function() {
                    $("#taskModal").modal("hide");
                    table.ajax.reload();
                },
                error: function(xhr) {
                    $(".error").text("");
                    console.log(xhr);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        if (errors.title) {
                            $("#error-title").text(errors.title[0]);
                        }
                        if (errors.priority) {
                            $("#error-priority").text(errors.priority[0]);
                        }
                        if (errors.status) {
                            $("#error-status").text(errors.status[0]);
                        }
                        if (errors.due_date) {
                            $("#error-due_date").text(errors.due_date[0]);
                        }

                    } else {
                        alert("Something went wrong!");
                    }
                }
            });

        });

        $("#taskTable").on("click", ".editBtn", function() {
            let id = $(this).data("id");

            $.get(`/api/task/${id}`, function(task) {
                $("#task_id").val(task.data.id);
                $("#title").val(task.data.title);
                $("#description").val(task.data.description);
                $("#priority").val(task.data.priority);
                $("#status").val(task.data.status);
                $("#due_date").val(task.data.due_date);

                $("#taskModal").modal("show");
            });
        });

        $("#taskTable").on("click", ".deleteBtn", function() {
            let id = $(this).data("id");

            if (!confirm("Delete this task?")) return;

            $.ajax({
                url: `/api/tasks/${id}`,
                method: "DELETE",
                success: function() {
                    table.ajax.reload();
                }
            });
        });

        $("#taskTable").on("change", ".change-status", function() {

            let id = $(this).data("id");
            let newStatus = $(this).val();

            let rowData = table.row($(this).closest("tr")).data();

            $.ajax({
                url: `/api/tasks/${id}`,
                method: "PUT",
                data: {
                    title: rowData.title,
                    priority: rowData.priority,
                    due_date: rowData.due_date,
                    description: rowData.description ?? "",
                    status: newStatus,
                },
                success: function(res) {
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    console.log(xhr.responseJSON);
                    let html = xhr.responseJSON.message;
                    $("#alertBox").removeClass("d-none");
                    $("#alertBox").html(html);
                    table.ajax.reload(null, false);
                }
            });

        });
    </script>

</body>

</html>
