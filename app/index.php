<?php
include 'config.php';
include 'partials/header.php';

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");

$totalStudents = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$avgMarks = $conn->query("SELECT AVG(average) as avg_marks FROM students")->fetch_assoc()['avg_marks'];
$topper = $conn->query("SELECT student_name, total FROM students ORDER BY total DESC LIMIT 1")->fetch_assoc();
?>

<div class="stats">
    <div class="stat-box">
        <h3>Total Students</h3>
        <p><?php echo $totalStudents; ?></p>
    </div>
    <div class="stat-box">
        <h3>Class Average</h3>
        <p><?php echo number_format($avgMarks ?? 0, 2); ?></p>
    </div>
    <div class="stat-box">
        <h3>Topper</h3>
        <p><?php echo $topper ? $topper['student_name'] : 'N/A'; ?></p>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom: 20px;">Student Records</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Roll No</th>
                    <th><?php echo "Subject 1"; ?></th>
                    <th><?php echo "Marks 1"; ?></th>
                    <th><?php echo "Subject 2"; ?></th>
                    <th><?php echo "Marks 2"; ?></th>
                    <th><?php echo "Subject 3"; ?></th>
                    <th><?php echo "Marks 3"; ?></th>
                    <th>Total</th>
                    <th>Average</th>
                    <th>Grade</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject1']); ?></td>
                        <td><?php echo $row['marks1']; ?></td>
                        <td><?php echo htmlspecialchars($row['subject2']); ?></td>
                        <td><?php echo $row['marks2']; ?></td>
                        <td><?php echo htmlspecialchars($row['subject3']); ?></td>
                        <td><?php echo $row['marks3']; ?></td>
                        <td><?php echo $row['total']; ?></td>
                        <td><?php echo $row['average']; ?></td>
                        <td>
                            <?php
                            $gradeClass = "c";
                            if ($row['grade'] == 'A+') $gradeClass = "a-plus";
                            elseif ($row['grade'] == 'A') $gradeClass = "a";
                            elseif ($row['grade'] == 'B') $gradeClass = "b";
                            ?>
                            <span class="badge <?php echo $gradeClass; ?>">
                                <?php echo $row['grade']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn edit">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn delete" onclick="return confirm('Delete this record?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty-text">No student records found.</p>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
