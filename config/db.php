<?php

return [
    //modificar estos datos como la base que se ha creado para el proyecto
    //para crear un nuevo proyecto de yii: composer create-project --prefer-dist yiisoft/yii2-app-basic basic
    //para levantar el server: php yii serve --port=8888
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=biblioteca',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',


    
];
