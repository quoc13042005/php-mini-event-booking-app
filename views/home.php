<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['app_name']) ?></title>
    <style>
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        line-height: 1.6;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        color: #2c3e50;
        background-color: #f8f9fa;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .event-card {
        background: white;
        border: 1px solid #e1e8ed;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .event-card h3 {
        margin-top: 0;
        color: #3498db;
    }

    .status-open {
        color: #27ae60;
        font-weight: bold;
        background: #e8f8f5;
        padding: 4px 8px;
        border-radius: 4px;
    }

    .status-full {
        color: #e74c3c;
        font-weight: bold;
        background: #fdedec;
        padding: 4px 8px;
        border-radius: 4px;
    }

    .badge {
        display: inline-block;
        background: #ecf0f1;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.9em;
        margin-bottom: 10px;
    }
    </style>
</head>

<body>
    <div class="header">
        <h1>🚀 <?= htmlspecialchars($data['app_name']) ?></h1>
        <p>Tổ chức bởi: <strong><?= htmlspecialchars($data['organizer']) ?></strong></p>
        <p><em>Quy định: Tối đa <?= htmlspecialchars((string)$data['max_tickets']) ?> vé / 1 lượt đăng ký.</em></p>
    </div>

    <h2>📅 Lịch Trình Sự Kiện</h2>
    <?php foreach ($data['events'] as $event): ?>
    <div class="event-card">
        <h3><?= htmlspecialchars($event['title']) ?></h3>
        <span class="badge">Mã ID: <?= htmlspecialchars((string)$event['id']) ?></span>
        <p><strong>Diễn giả:</strong> <?= htmlspecialchars($event['speaker']) ?></p>
        <p><strong>Ngày tổ chức:</strong> <?= date('d/m/Y', strtotime($event['date'])) ?></p>
        <p><strong>Trạng thái:</strong>
            <?php if ($event['seats_available'] > 0): ?>
            <span class="status-open">Còn <?= htmlspecialchars((string)$event['seats_available']) ?> chỗ</span>
            <?php else: ?>
            <span class="status-full">Hết chỗ</span>
            <?php endif; ?>
        </p>
    </div>
    <?php endforeach; ?>
</body>

</html>