<?php
require 'config.php';

$stmt = $db->query("
    SELECT users.id as user_id, users.name as user_name, 
           orders.id as order_id, orders.title, orders.cost
    FROM users 
    LEFT JOIN orders ON users.id = orders.user_id
    ORDER BY users.name
");
$data = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary-color: #009ba6ff;
            --secondary-color: #abababff;
            --success-color: #4f00a39e;
            --light-color: #ffffffff;
            --dark-color: #1d2c2dff;
            --border-color: #002223ff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: var(--light-color);
            padding: 15px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        h1 {
            color: var(--primary-color);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        
        .description {
            color: var(--secondary-color);
            font-size: 0.95rem;
        }
        
        .controls {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9ff;
            border-radius: 8px;
        }
        
        @media (min-width: 768px) {
            .controls {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }
        
        .filter-box {
            flex: 1;
        }
        
        .filter-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            font-size: 16px;
        }
        
        .filter-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 12px 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
                
        .btn-secondary {
            background: var(--secondary-color);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        
        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--primary-color);
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            position: relative;
        }
            
        tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s;
        }
        td {
            padding: 15px;
        }
        
        .cost {
            color: var(--success-color);
            font-weight: 600;
            text-align: right;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--secondary-color);
        }
        
        footer {
            margin-top: 30px;
            text-align: center;
            color: var(--secondary-color);
            font-size: 0.9rem;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }
        
        @media (max-width: 767px) {
            .container {
                padding: 15px;
            }
            
            h1 {
                font-size: 1.5rem;
            }
            
            table, thead, tbody, th, td, tr {
                display: block;
            }
            
            thead {
                display: none;
            }
            
            tr {
                margin-bottom: 15px;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 15px;
            }
            
            td {
                padding: 10px 15px;
                padding-left: 50%;
                position: relative;
                border: none;
            }
            
            td:before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                font-weight: 600;
                color: var(--primary-color);
            }
            
            .cost {
                text-align: left;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                text-align: center;
            }
        }
        
        @media (min-width: 768px) {
            body {
                padding: 30px;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            .filter-input {
                max-width: 400px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
        </header>
        
        <div class="controls">
            <div class="filter-box">
                <input type="text" 
                       id="filterInput" 
                       class="filter-input" 
                       placeholder="Введите имя пользователя для фильтрации..."
                       aria-label="Фильтр по имени пользователя">
            </div>
            <div class="actions">
                <button class="btn" onclick="refreshData()">Обновить</button>
            </div>
        </div>
        
        <div class="table-container">
            <table id="dataTable">
                <thead>
                    <tr>
                        <th onclick="sortTable(0)">Имя пользователя</th>
                        <th onclick="sortTable(1)">Название заказа</th>
                        <th onclick="sortTable(2)">Стоимость</th>
                        <th onclick="sortTable(3)">ID заказа</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                        <?php foreach ($data as $row): ?>
                        <tr>
                            <td data-label="Имя пользователя"><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td data-label="Название заказа"><?php echo htmlspecialchars($row['title']); ?></td>
                            <td data-label="Стоимость" class="cost"><?php echo number_format($row['cost'], 2, ',', ' '); ?> ₽</td>
                            <td data-label="ID заказа"><?php echo $row['order_id']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
    </div>

    <script>

document.getElementById('filterInput').onkeyup = function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        let name = row.cells[0].textContent.toLowerCase();
        row.style.display = name.includes(filter) ? '' : 'none';
    });
};

function sortTable(colIndex) {
    let rows = Array.from(document.querySelectorAll('tbody tr'));
    
    rows.sort((a, b) => {
        let aVal = a.cells[colIndex].textContent;
        let bVal = b.cells[colIndex].textContent;

        if (colIndex === 2 || colIndex === 3) {
            aVal = parseFloat(aVal) || 0;
            bVal = parseFloat(bVal) || 0;
        }
        
        return aVal > bVal ? 1 : -1;
    });
    
    let tbody = document.querySelector('tbody');
    rows.forEach(row => tbody.appendChild(row));
}
</script>
</body>
</html>