<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "libros".
 *
 * @property int $id
 * @property string $titulo
 * @property string $autor
 * @property string $imagen
 * @property string $sinopsis
 */
class Libros extends \yii\db\ActiveRecord
{
    //se requiere poder visualizar el archivo de manera publica
    public $archivo;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'libros';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            //no se coloca la imagen como requerida porque el campo que se usa para validar es el archivo
            [['titulo', 'autor', 'sinopsis'], 'required'],
            [['titulo', 'autor'], 'string', 'max' => 255],
            //[['imagen'], 'string', 'max' => 2500],
            //se cambia el tipo de archivo para poder permitir cargar una imagen como tal y no solo un string
            //se habilita una carpeta llamada uploads dentro de la carpeta web para este fin
            [['archivo'], 'file', 'extensions'=>'jpg,png'],
            [['sinopsis'], 'string', 'max' => 10000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Titulo',
            'autor' => 'Autor',
            'archivo' => 'Imagen',
            'sinopsis' => 'Sinopsis',
        ];
    }

}
