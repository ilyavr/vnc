<?php
    include 'config.php';

    if(isset($_POST["id"]) && isset($_POST["name"]) && isset($_POST["comment"]) && isset($_POST["login"]) && isset($_POST["password"]) && isset($_POST["address"]) && isset($_POST["port"])) {
      
        $id = $conn->real_escape_string($_POST["id"]);
        $name = $conn->real_escape_string($_POST["name"]);      
        $comment = $conn->real_escape_string($_POST["comment"]);
        $login= $conn->real_escape_string($_POST["login"]);
        $password = $conn->real_escape_string($_POST["password"]);
        $address = $conn->real_escape_string($_POST["address"]);
        $port = $conn->real_escape_string($_POST["port"]);


//        $token_id = (str_replace('.', '',$address)) . $port; //для token.list файла
        // $token_id = $id;
//        $link = "https://www1.biryusa.corp/modules/vnc/vnc.html?path=websockify/?token=" . $token_id;
	$token_id = (str_replace('.', '',$address)) . $port;
	$link = "https://www1.biryusa.corp/modules/vnc/vnc.php?path=websockify/?token=" . $token_id;
        

    $sql_exists = "SELECT * FROM configs WHERE id = $id";
    $result = $conn->query($sql_exists);
    $required = ['name', 'login', 'password', 'address', 'port'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo "<script>alert('Не заполнено обязательное поле $field'); window.history.back();</script>";
            exit();
        }
    }
    if ($result->num_rows > 0) {
        // Получаем старый адрес для удаления
        $row = $result->fetch_assoc();
        $old_token = str_replace('.', '', $row['address']) . $row['port'];
        
        if ($address !=$row['address']){
            $check_sql = "SELECT * FROM configs WHERE address = '$address'";
            $check_result = $conn->query($check_sql);
            if ($check_result->num_rows > 0) {
                echo "<script>alert('Такой адрес уже используется'); window.history.back();</script>";
                exit();
            }
        }
        // Читаем весь файл
        $lines = file('token.list', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        // Удаляем старую запись
        $new_lines = [];
        foreach ($lines as $line) {
            if (strpos($line, $old_token) === false) {
                $new_lines[] = $line;
            }
        }
        
        // Записываем обновлённый файл
        file_put_contents('token.list', implode(PHP_EOL, $new_lines) . PHP_EOL);
        
        // Обновляем запись в БД
        $sql = "UPDATE configs SET 
                name = '$name', 
                comment = '$comment', 
                login = '$login', 
                password = '$password', 
                address = '$address', 
                port = '$port',
                link = '$link'
                WHERE id = $id";
    } else {

        $check_sql = "SELECT * FROM configs WHERE address = '$address'";
        $check_result = $conn->query($check_sql);
        if ($check_result->num_rows > 0) {
            echo "<script>alert('Такой адрес уже используется!'); window.history.back();</script>";
            exit(); 
        }
        // Добавляем новую запись в БД
        $sql = "INSERT INTO configs 
                (name, date, comment, login, password, address, port,link) 
                VALUES
                ('$name', NOW(), '$comment', '$login', '$password', '$address', '$port','$link')";
    }
    
    // Выполняем SQL-запрос
    if ($conn->query($sql)) {

        $current_content = file_get_contents('token.list');
        
        // Если файл не пустой И не заканчивается на перевод строки
        if (!empty($current_content) && substr($current_content, -1) !== "\n") {
            file_put_contents('token.list', PHP_EOL, FILE_APPEND);
        }
        // Подготавливаем новую запись
        $token_element = $token_id . ": " . $address . ":" . $port . PHP_EOL;
        file_put_contents('token.list', $token_element, FILE_APPEND);
        
        header('Location: /modules/vnc/protected/admin.php');
        exit();
    } else {
        echo "Ошибка: " . $conn->error;
    }
        

        
        $conn->close();
   }

?>
