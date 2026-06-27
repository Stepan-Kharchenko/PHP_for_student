<?php
namespace SQL{
    class ExceptPDO{
        public function query(string $execute){
            return 0;
            echo 'database is not connected';
        }
    } $mainid = ['integer','primary key','auto_increment'];
    require_once __DIR__.'/vendor/autoload.php';
    use Dotenv;
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    $host = $_ENV['DB_HOST'];
    $database = $_ENV['DB_NAME'];
    $user = $_ENV['DB_USERNAME'];
    $password = $_ENV['DB_PASS'];

    $charset = 'utf8mb4';
    $dsn = "mysql:host=$host;dbname=$database;charset=$charset";
    $options = [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
        ];
    try {
        $pdo = new \PDO($dsn,$user,$password,$options);
        //echo "Подключено\n";
    } catch (\PDOException $e) {
        $pdo = new ExceptPDO();
        echo $e->getMessage();
    } function get_pdo(){
        global $pdo;
        return $pdo;
    }
    function create_table(string $tablename, array $arr, bool $debug=false):bool{
        global $pdo;
        $execute = "CREATE TABLE IF NOT EXISTS $tablename(\n";
        foreach ($arr as $column_name => $limits){
            if (gettype($column_name)!='string' || gettype($limits)!='array'){
                echo 'Type Error'; return false;
            } $s = '    '.$column_name.' ';
            foreach ($limits as $i){
                if (gettype($i) != 'string'){
                    echo 'Type Error'; return false;
                } $s .= strtoupper($i).' ';
            } $execute .= $s.",\n";
        } $execute = mb_substr($execute,0,-3)."\n);\n";
        if ($debug){
            echo $execute;
        } $pdo->query(strtolower($execute));
        return true;
    }

    function insert(string $tablename, array $arr, bool $debug=false):bool{
        global $pdo;
        $execute = "INSERT INTO $tablename (";
        foreach (array_keys($arr) as $i){
            if (gettype($i)!='string'){
                echo 'Type Error'; return false;
            } else {
                $execute .= "$i, ";
            }
        } $execute = mb_substr($execute,0,-2).")\nVALUES (";
        foreach ($arr as $i){
            if (gettype($i)=='string'){ $i = "'$i'"; }
            $execute .= "$i, ";
        } $execute = mb_substr($execute,0,-2).");\n";
        if ($debug)
            echo $execute;
        $pdo->query(strtolower($execute));
        return true;
    }
    function select(string $tablename, array $fields, string $filter='1=1',array $sort=[],
    bool $debug=false):array{
        global $pdo;
        if ($fields==[])
            $execute = "SELECT * FROM $tablename WHERE $filter";
        else{
            $execute = 'SELECT '.implode(', ',$fields)." FROM $tablename WHERE $filter";
        }
        if ($sort!=[]){
            $execute .= 'ORDER BY';
            foreach ($sort as $field => $desk){
                $execute .= "$field ".($desk ? 'DESK' : 'ASK').', ';
            } $execute = mb_substr($execute,0,-2);
        } if ($debug)
            echo $execute.";\n";
        $result = []; $select = $pdo->query(strtolower($execute));
        while ($row = $select->fetch()){
            $result[] = $row;
        } return $result;
    } 

    function delete(string $tablename, string $filter='1=1', bool $debug=false):void{
        global $pdo;
        $execute = "DELETE FROM $tablename WHERE $filter;\n";
        if ($debug)
            echo $execute;
        $pdo->query(strtolower($execute));
    }

    // $pdo->query('delete from subjects');
    // foreach (['users','subjects','themes','exersizes','results'] as $i){
    //     try {
    //         $pdo->query("drop table $i");
    //     } catch (Exception $i){
    //         continue;
    //     }
    // }

    // create_table('users',['id' => $mainid,
    // 'first_name' => ['varchar(30)','not null'],
    // 'last_name' => ['varchar(30)','not null'],
    // 'email' => ['varchar(50)','not null','unique'],
    // 'password' => ['varchar(30)','not null'],
    // 'created_at' => ['timestamp','default current_timestamp'],
    // 'class' => ['smallint','default 11']],true);

    // create_table('subjects',['id' => $mainid,
    // 'subject' => ['varchar(25)','not null','unique']],true);
    // create_table('themes',['id' => ['integer','primary key','auto_increment'],
    // 'subject' => ['integer,','foreign key (subject)','references subjects(id)',
    // 'on delete cascade on update cascade'],
    // 'about' => ['text']],true);
    // foreach (['physic','mathematic'] as $i){
    //     insert('subjects',['subject' => $i],true);
    // }

    // create_table('exersizes',['id' => $mainid,
    // 'theme' => ['integer,','foreign key (theme)','references themes(id)',
    // 'on delete cascade on update cascade'],
    // 'exersize' => ['text','not null'],
    // 'answer' => ['varchar(255)','not null'],
    // 'class' => ['smallint','default 11']],true);

    // create_table('results',['id' => $mainid,
    // 'user_id' => ['integer,','foreign key (user_id)','references users(id)',
    // 'on delete cascade on update cascade'],
    // 'exersize_id' => ['integer,','foreign key (exersize_id)','references exersizes(id)',
    // 'on delete cascade on update cascade'],
    // 'variant' => ['integer','default 1'],
    // 'ball' => ['smallint','default -1']],true);
}