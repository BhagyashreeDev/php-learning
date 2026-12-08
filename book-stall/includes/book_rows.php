<?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td>
                <img src="<?php echo htmlspecialchars($row["image"]); ?>" alt="cover" width="55" height="75" class="rounded border object-fit-cover">
            </td>
            <td><?php echo htmlspecialchars($row["title"]); ?></td>
            <td><?php echo htmlspecialchars($row["author"]); ?></td>
            <td>Rs. <?php echo number_format((float)$row["price"], 2); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger" onclick="return confirm('DELETE this book?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center text-muted">No books found.</td>
    </tr>
<?php endif; ?>