<?php
include 'config.php';

session_start();

// if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated']) {
//     header("Location: protected/admin.php");
//     exit();
// }

if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === '***') {
        $_SESSION['admin_authenticated'] = true; 
        header("Location: protected/admin.php");
        exit();
    } else {
        $password_error = "Неверный пароль!";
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
    <title>VNC Manager Biryusa</title>
    <script src="jquery/jquery-3.7.1.js"></script>
    <link href="dataTables/datatables.min.css" rel="stylesheet">
    <link rel="stylesheet" href=" https://use.fontawesome.com/releases/v6.7.2/css/all.css">
    <script src="dataTables/datatables.min.js"></script>
    <style>
        .container {
            margin-top: 20px;
        }
        .pagination{
            justify-content: center;
            
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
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
        /* Стили для модального окна пароля */
        #password-modal {
            display: none;
        }
        .password-modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
        }
        .password-error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand bg-body-tertiary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="./logo-biryusa.png" alt="Logo" width="100" height="28" class="d-inline-block align-text-top">
      VNC Manager Biryusa
    </a>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="#" id="admin-link">Admin</a>
        </li>
      </ul>
      </div>
    </div>
</nav>

<!-- Модальное окно для ввода пароля -->
<div class="modal" id="password-modal">
    <div class="password-modal-content">
        <p>Введите пароль администратора</p>
        <form method="post" action="">
            <div class="form-group">
                <input type="password" class="form-control" name="admin_password" placeholder="Пароль" required>
            </div>
            <?php if(isset($password_error)): ?>
                <div class="password-error"><?php echo $password_error; ?></div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary" style="margin-top: 10px;">Войти</button>
        </form>
    </div>
</div>

<div class="container mt-5">
    <p>Для управления пользователь должен быть в группе gTaskVNC и авторизован на <a href = "https://www1.biryusa.corp">сайте.</a></p>
    <p>Просмотр VNC через карты: <a href = "https://www1.biryusa.corp/modules/monitorZH-1/">Новая</a> и
    <a href = "http://172.16.0.8/modules/tasks/monitorZH-1/"> Старая </a></p>
    <form method="post" action="">
    <table id="example" class="table table-striped table-bordered" style="width:100%">
        
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Комментарий</th>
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
                            <td>    <a href="<?php echo $row['link']?>" target="_blank" title = "Открыть" style = "margin:10%;">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <i class="fa-regular fa-pen-to-square" style="margin-right: 3%; padding: 1%; background: none; border: none; cursor: pointer;"  title="Редактировать" onclick="open_form_show_details(<?php echo $row['id']?>)"> </i>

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
   </form> 
</div>
<div class="modal" id="edit_modal">
    <div class="modal-content">
    <form id="form_add_element" action="./update.php" method="POST">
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
                <input type="text" class="form-control" name="address"id="address" placeholder="Введите IP-адрес" pattern="^(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$" readonly required>
            </div>
            <div class="form-group" hidden>
                <label for="port">Порт</label>
                <input type="text" class="form-control" name="port" id="port" placeholder="Введите порт" pattern= "^\d{1,5}$" required>
            </div>
            <div class="form-group" hidden>
                <label for="login">Имя пользователя</label>
                <input type="text" class="form-control" name="login" id="login"  placeholder="Введите имя пользователя" required>
            </div>
            <div class="form-group" hidden>
                <label for="password">Пароль</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Введите пароль" required>
                <div class="show_pass">
                    <input type="checkbox" name="cb_pass" id="cb_pass" >
                    <label for="cb_pass">Показать пароль</label>
                </div>
                
            </div>
            <p></p>
            <button id="button_add_element" type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>

<script>
    // Обработчик клика по ссылке Admin
    document.getElementById('admin-link').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('password-modal').style.display = 'flex';
    });

    // Закрытие модального окна пароля при клике вне его
    window.addEventListener('click', function(event) {
        if (event.target == document.getElementById('password-modal')) {
            document.getElementById('password-modal').style.display = 'none';
        }
    });

    window.addEventListener('click', function(event) {
        if (event.target == document.getElementById('edit_modal')) {
            document.getElementById('edit_modal').style.display = 'none';
        }
    });
    //открытые формы для редактирования
    function open_form_show_details(el_id){
        $.get('./get_data.php', {id : el_id}, function(data){
            $('#id').val(data.id);
            $('#name').val(data.name);
            $('#comment').val(data.comment);
            $('#address').val(data.address);
            $('#port').val(data.port);
            $('#login').val(data.login);
            $('#password').val(data.password);

            document.getElementById('edit_modal').style.display = 'flex';
        }, 'json')
    }

    document.getElementById('button_close_form').onclick = function() {
        document.getElementById('edit_modal').style.display = 'none';
        $('#id').val();
        $('#name').val('');
        $('#comment').val('');
        $('#address').val('');
        $('#port').val('');
        $('#login').val('');
        $('#password').val('');
    };

    let searchText = ['Панель...', 'Вход сборки...', 'Ряд...', 'ШУ...','Пульт...','Экспедиция...','Медицина...','Выход на...','ЗТО...','Шкаф...']
    let randomIndex = Math.floor(Math.random() * searchText.length);
    //Инициализация DataTables
    $(document).ready(function() {
    $('#example').DataTable({
        'bInfo': false,
        pageLength:20,
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.2.2/i18n/ru.json', 
            search: "Поиск:", 
            searchPlaceholder: searchText[randomIndex], 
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