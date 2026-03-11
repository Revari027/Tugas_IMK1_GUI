<?php
    include "koneksi.php";

    if (isset($_POST['add'])) {
        $task = $_POST['task'];
        $date = $_POST['date'];

        mysqli_query($conn, "INSERT INTO tasks(task_name,due_date,status)
        VALUES('$task','$date','todo')");
    }

    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $task = $_POST['task'];
        $date = $_POST['date'];

        mysqli_query($conn, "UPDATE tasks
        SET task_name='$task', due_date='$date'
        WHERE id=$id");
    }

    $todo = mysqli_query($conn, "SELECT * FROM tasks WHERE status='todo'");
    $done = mysqli_query($conn, "SELECT * FROM tasks WHERE status='done'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        .board {
            display: flex;
            gap: 30px;
        }

        .column {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            min-height: 200px;
            box-shadow: 0 3px 10px rgba(0,0,0,.1);
        }

        .task {
            background: #3498db;
            color: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            cursor: grab;
        }

        .task small {
            display: block;
            margin-top: 5px;
        }

        .btn {
            margin-top: 5px;
            padding: 5px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .edit {
            background: #f1c40f;
        }

        .delete {
            background: #e74c3c;
            color: white;
        }
    </style>

</head>

<body>

<h1>Task Manager</h1>

<form method="POST">
    <input type="text" name="task" placeholder="Nama tugas" required>
    <input type="date" name="date" required>
    <button name="add">Tambah</button>
</form>

<br>

<div class="board">

    <div class="column" id="todo" ondrop="drop(event)" ondragover="allowDrop(event)">
        <h3>Todo</h3>

        <?php while ($row = mysqli_fetch_assoc($todo)) { ?>

            <div class="task"
                 id="task<?php echo $row['id']; ?>"
                 draggable="true"
                 ondragstart="drag(event)">

                <b><?php echo $row['task_name']; ?></b>
                <small><?php echo $row['due_date']; ?></small>

                <a href="?hapus=<?php echo $row['id']; ?>">
                    <button class="btn delete">Hapus</button>
                </a>

                <button class="btn edit"
                        onclick="editTask(<?php echo $row['id']; ?>,'<?php echo $row['task_name']; ?>','<?php echo $row['due_date']; ?>')">
                    Edit
                </button>

            </div>

        <?php } ?>

    </div>

    <div class="column" id="done" ondrop="drop(event)" ondragover="allowDrop(event)">
        <h3>Done</h3>

        <?php while ($row = mysqli_fetch_assoc($done)) { ?>

            <div class="task"
                 id="task<?php echo $row['id']; ?>"
                 draggable="true"
                 ondragstart="drag(event)">

                <b><?php echo $row['task_name']; ?></b>
                <small><?php echo $row['due_date']; ?></small>

            </div>

        <?php } ?>

    </div>

</div>

<div id="editForm" style="display:none;margin-top:20px;background:white;padding:20px;border-radius:10px">
    <h3>Edit Task</h3>

    <form method="POST">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="task" id="edit_task" required>
        <input type="date" name="date" id="edit_date" required>
        <button name="update">Update</button>
    </form>
</div>

<script>

function allowDrop(e) {
    e.preventDefault();
}

function drag(e) {
    e.dataTransfer.setData("text", e.target.id);
}

function drop(e) {
    e.preventDefault();
    var data = e.dataTransfer.getData("text");
    e.target.appendChild(document.getElementById(data));
}

function editTask(id, name, date) {
    document.getElementById("editForm").style.display = "block";
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_task").value = name;
    document.getElementById("edit_date").value = date;
}

</script>

</body>
</html>