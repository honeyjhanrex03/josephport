<?php 
require_once 'includes/header.php'; 

// Automatically create the messages table if it doesn't exist
try {
    $pdo->query("SELECT 1 FROM messages LIMIT 1");
} catch (Exception $e) {
    // Table doesn't exist, let's create it
    $pdo->exec("CREATE TABLE messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) DEFAULT NULL,
        message TEXT NOT NULL,
        status ENUM('unread', 'read') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}

// Handle Delete Message
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Message deleted successfully!";
    echo "<script>window.location.href='';</script>";
    exit;
}

// Mark as read when viewing (handled implicitly or via a separate action if needed)
if (isset($_GET['mark_read'])) {
    $id = $_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE messages SET status = 'read' WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>window.location.href='';</script>";
    exit;
}

// Fetch messages
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
?>

<div class="page-title">
    <span>MESSAGES</span>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="10%">Status</th>
                    <th width="15%">Name</th>
                    <th width="20%">Email</th>
                    <th width="35%">Message</th>
                    <th width="10%">Date</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($messages as $msg): ?>
                <tr class="<?= $msg['status'] == 'unread' ? 'fw-bold' : '' ?>">
                    <td>
                        <?php if($msg['status'] == 'unread'): ?>
                            <span class="badge bg-primary">New</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Read</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($msg['name']) ?></td>
                    <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="text-white text-decoration-none"><?= htmlspecialchars($msg['email']) ?></a></td>
                    <td><?= nl2br(htmlspecialchars(substr($msg['message'], 0, 50))) ?><?= strlen($msg['message']) > 50 ? '...' : '' ?></td>
                    <td><small><?= date('M d, Y', strtotime($msg['created_at'])) ?></small></td>
                    <td style="white-space: nowrap;">
                        <?php if($msg['status'] == 'unread'): ?>
                            <a href="messages?mark_read=<?= $msg['id'] ?>" class="btn btn-sm btn-success py-1 px-2" title="Mark as Read"><i class="fa-solid fa-check"></i></a>
                        <?php endif; ?>
                        <button onclick="confirmDelete('messages.php?delete=<?= $msg['id'] ?>')" class="btn btn-sm btn-danger py-1 px-2"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($messages)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fa-solid fa-inbox text-muted mb-3 opacity-50" style="font-size: 3rem;"></i>
                        <p class="text-muted mb-0">No messages found.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
