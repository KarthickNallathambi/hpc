<?php
require_once 'admin/includes/db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$container = $_GET['container'] ?? 'latest';
$items_per_page = 3;
$offset = ($page - 1) * $items_per_page;

$where_clause = $container === 'latest' ? 
    "event_date >= CURDATE()" : 
    "event_date < CURDATE()";

$total_stmt = $conn->query("SELECT COUNT(*) FROM news_events WHERE $where_clause");
$total_items = $total_stmt->fetchColumn();
$total_pages = ceil($total_items / $items_per_page);

$items_per_page = max(0, (int)$items_per_page);
$offset = max(0, (int)$offset);



$stmt = $conn->prepare("SELECT * FROM news_events WHERE $where_clause 
                     ORDER BY " . ($container === 'latest' ? 'created_at' : 'event_date') . " DESC 
                     LIMIT ? OFFSET ?");
$stmt->bindValue(1, $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();




while($row = $stmt->fetch()) { ?>
    <div class="news-item">
        <img src="<?php echo $row['poster'] ? htmlspecialchars($row['poster']) : 'assets/images/default-event.jpg'; ?>" 
             class="news-image" alt="<?php echo htmlspecialchars($row['title']); ?>">
        <div class="news-content">
            <span class="news-tag"><?php echo $container === 'latest' ? 'Featured News' : 'Past Event'; ?></span>
            <a href="news-detail.php?id=<?php echo $row['id']; ?>" class="news-title">
                <?php echo htmlspecialchars($row['title']); ?>
            </a>
            <div class="news-date">
                <i class="far fa-calendar-alt"></i> 
                <?php echo date('d', strtotime($row['event_date'])); ?>
            </div>
            <p class="news-description">
                <?php echo nl2br(htmlspecialchars(substr($row['description'], 0, 150))); ?>...
            </p>
            <div class="d-flex justify-content-between align-items-center">
                <a href="news-detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">
                    View More <i class="fas fa-arrow-right ms-1"></i>
                </a>
                <i class="fas fa-share-alt share-icon"></i>
            </div>
        </div>
    </div>
<?php } 

if($total_pages > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php if($page > 1): ?>
        <li class="page-item">
            <a class="page-link" href="#" data-page="<?php echo ($page - 1); ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>
        <?php endif; ?>

        <?php for($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
            <a class="page-link" href="#" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
        </li>
        <?php endfor; ?>

        <?php if($page < $total_pages): ?>
        <li class="page-item">
            <a class="page-link" href="#" data-page="<?php echo ($page + 1); ?>" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>