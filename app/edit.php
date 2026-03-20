<?php
include 'config.php';
include 'partials/header.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id = $id");
$row = $result->fetch_assoc();
?>

<div class="card">
    <h2 style="margin-bottom: 20px;">Edit Student Marks</h2>

    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Student Name</label>
                <input type="text" name="student_name" value="<?php echo htmlspecialchars($row['student_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Roll Number</label>
                <input type="text" name="roll_no" value="<?php echo htmlspecialchars($row['roll_no']); ?>" required>
            </div>

            <div class="form-group">
                <label>Subject 1 Name</label>
                <input type="text" name="subject1" value="<?php echo htmlspecialchars($row['subject1']); ?>" required>
            </div>

            <div class="form-group">
                <label>Marks 1</label>
                <input type="number" name="marks1" min="0" max="100" value="<?php echo $row['marks1']; ?>" required>
            </div>

            <div class="form-group">
                <label>Subject 2 Name</label>
                <input type="text" name="subject2" value="<?php echo htmlspecialchars($row['subject2']); ?>" required>
            </div>

            <div class="form-group">
                <label>Marks 2</label>
                <input type="number" name="marks2" min="0" max="100" value="<?php echo $row['marks2']; ?>" required>
            </div>

            <div class="form-group">
                <label>Subject 3 Name</label>
                <input type="text" name="subject3" value="<?php echo htmlspecialchars($row['subject3']); ?>" required>
            </div>

            <div class="form-group">
                <label>Marks 3</label>
                <input type="number" name="marks3" min="0" max="100" value="<?php echo $row['marks3']; ?>" required>
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn primary">Update Student</button>
            <a href="index.php" class="btn secondary">Back</a>
        </div>
    </form>
</div>

<?php include 'partials/footer.php'; ?>
