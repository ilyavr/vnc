<?php 
session_start();
if (!isset($_SESSION['admin_authenticated']) || !$_SESSION['admin_authenticated']) {
    header("Location: ../index.php");
    exit();
}
?>


<?php

include '../config.php';

// Обработка удаления одной записи
if(isset($_POST['delete_single'])) {
    $id = (int)$_POST['delete_id'];
    
    // Получаем данные для удаления из файла
    $res = $conn->query("SELECT address, port FROM configs WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $address = str_replace('.', '', $row['address']) . $row['port'];
        $fileContents = file_get_contents('../token.list');
        $fileContents = trim($fileContents);
        $lines = preg_split('/\r\n|\n|\r/', $fileContents);
        $lines = array_filter($lines, function($line) {
            return trim($line) !== '';
        });
        $newLines = [];
        
        foreach($lines as $line) {
            if(strpos(trim($line), $address) === false) {
                $newLines[] = trim($line);
            }
        }
        $newLines = array_unique($newLines);
        file_put_contents('../token.list', implode(PHP_EOL, $newLines));
        
        // Удаляем из БД
        $conn->query("DELETE FROM configs WHERE id = $id");
        
        // Перезагружаем страницу
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

$sql = "SELECT * FROM configs;";
$result = $conn->query($sql);
$conn->close();
?>



<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href=" https://use.fontawesome.com/releases/v6.7.2/css/all.css">
    <title>VNC Manager Biryusa</title>

    <script src="../jquery/jquery-3.7.1.js"></script>
    <link href="../dataTables/datatables.min.css" rel="stylesheet">
    <script src="../dataTables/datatables.min.js"></script>
    <style>
        .container {
            margin-top: 20px;
        }
        .pagination{
            justify-content: center;
            
        }
        .modal {
            display: none; /* Скрываем модальную форму по умолчанию */
            position: fixed;
            z-index: 1000; /* Устанавливаем высокий z-index, чтобы форма была поверх других элементов */
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Полупрозрачный фон */
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: white;
            padding: 2%;
            border-radius: 5px;
            width: 600px;
            border-radius: 4%;
        }


        .bi-x-circle{
           
           float: right;
       }
        #table-form {
            z-index: 0;
            position:fixed;
        }
        .show_pass{
            margin: 1%;
        }
        a {
            
            text-decoration: none;
        }        
    </style>
</head>
<body>
<nav class="navbar navbar-expand bg-body-tertiary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="https://www1.biryusa.corp/page/tasks">
      <img src="../logo-biryusa.png" alt="Logo" width="100" height="28" class="d-inline-block align-text-top">
      VNC Manager Biryusa
    </a>
    </div>
</nav>
<div class="container mt-5">
    <form method="post" action="">
    <table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Название точки</th>
                <th>Комментарий</th>
                <th>Адрес</th>
                <th>Действия</th> 
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td onclick="open_form_show_details(<?php echo $row['id']?>)"><?php echo $row['id']; ?></td>
                            <td onclick="open_form_show_details(<?php echo $row['id']?>)"><?php echo $row['name']; ?></td>
                            <td><?php echo $row['comment']; ?></td>
                            <td><?php echo $row['address']; ?></td>
                            <td style="text-align: center;">
    <a href="<?php echo $row['link']?>" target="_blank" title="Открыть" style="margin-right: 3%; padding: 1%;">
        <i class="fa-solid fa-up-right-from-square"></i>
    </a>
    <form method="post" action="" style="display: inline;">
        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
        <button type="submit" name="delete_single" style="background: none; border: none; cursor: pointer; margin-right: 3%;" title="Удалить"
        onclick="return confirm ('Вы уверены, что хотите удалить <?php echo $row['name']; ?>')">
            <i class="fa-solid fa-xmark"></i>
        </button>
            <i class="fa-regular fa-pen-to-square" style="margin-right: 3%; padding: 1%; background: none; border: none; cursor: pointer;"  title="Редактировать" onclick="open_form_show_details(<?php echo $row['id']?>)"> </i>
    </form>
</td>   
                            
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Нет данных</td>
                    </tr>
                <?php endif; ?>
        </tbody>
    </table>
    <button id="button_open_form" type="button" name="open_form" class="btn btn-success">Добавить элемент</button>
   </form> 
</div>

<div class="modal" id="modal">
    <div class="modal-content">
    <form id="form_add_element" action="../update.php" method="POST">
        <svg  id='button_close_form' xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-circle" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
        </svg>
        <div class="form-group">
                <input type="hidden" class="form-control" name="id" id="id">
            </div>
        <div class="form-group">
                <label for="name">Название точки</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Введите название" required>
            </div>
            <div class="form-group">
                <label for="comment">Комментарий</label>
                <textarea class="form-control" name="comment" id="comment" rows="3"  placeholder="Введите комментарий"></textarea>
            </div>
            <div class="form-group">
                <label for="address">IP-адрес</label>
                <input type="text" class="form-control" name="address"id="address" placeholder="Введите IP-адрес" pattern="^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$" required>
            </div>
            <div class="form-group">
                <label for="port">Порт</label>
                <input type="text" class="form-control" name="port" id="port" placeholder="Введите порт" pattern= "^\d{1,5}$" required>
            </div>
            <div class="form-group">
                <label for="login">Имя пользователя</label>
                <input type="text" class="form-control" name="login" id="login"  placeholder="Введите имя пользователя" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Введите пароль" required>
                <div class="show_pass">
                    <input type="checkbox" name="cb_pass" id="cb_pass" >
                    <label for="cb_pass">Показать пароль</label>
                </div>
                
            </div>
            <button id="button_add_element" type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>
   




<script>

    //открытые формы для редактирования
    function open_form_show_details(el_id){
        $.get('../get_data.php', {id : el_id}, function(data){
            
            
            $('#id').val(data.id);
            $('#name').val(data.name);
            $('#comment').val(data.comment);
            $('#address').val(data.address);
            $('#port').val(data.port);
            $('#login').val(data.login);
            $('#password').val(data.password);


            document.getElementById('modal').style.display = 'flex';
        }, 'json')

    }



            //Открытие и закрытие формы для добавления элементов
    document.getElementById('button_open_form').onclick = function() {
        document.getElementById('modal').style.display = 'flex';
            };

    document.getElementById('button_close_form').onclick = function() {
            document.getElementById('modal').style.display = 'none';


            $('#id').val();
            $('#name').val('');
            $('#comment').val('');
            $('#address').val('');
            $('#port').val('');
            $('#login').val('');
            $('#password').val('');
        };


        //Инициализация DataTables
        $(document).ready(function() {
    $('#example').DataTable({
        'bInfo': false,
        pageLength:20,
        pageChange:false,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/ru.json', 
            search: "Поиск:", 
            lengthMenu: "Показать _MENU_ записей", 
            paginate: {
                first: "Первая",
                last: "Последняя",
                next: "→",
                previous: "←"
            },
            emptyTable: "Нет данных в таблице", 
            infoEmpty: "Нет записей для отображения",
            zeroRecords: "Ничего не найдено" 
        }
    });
});

    //Кнопка для просмотра пароля
    document.getElementById('cb_pass').onclick = function() {
        if (this.checked) {
            document.getElementById('password').type = 'text';
        } else {
            document.getElementById('password').type = 'password';
        }
    };


    //проверка валидации формы добавления нового элемента
    document.getElementById('form_add_element').addEventListener('submit', function(event){
        const form = document.getElementById('form_add_element');
        const ip_address_value= document.getElementById('address').value;
        
        const ip_patterns = ['255.255.255.255', '0.0.0.0'];
        const is_not_valid_ip = ip_patterns.includes(ip_address_value);

        if(is_not_valid_ip){
            event.preventDefault();
            alert("IP-адрес введен неверно");
        }

    });

</script>

</body>
</html>