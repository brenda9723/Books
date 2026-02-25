<?php

namespace app\controllers;

use app\models\Libros;
use app\models\LibrosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

use yii\web\UploadedFile;

/**
 * LibrosController implements the CRUD actions for Libros model.
 * Para poder ingresar al generador de cruds. http://localhost:8888/index.php?r=gii
 * Esto se ha creado con el generador de cruds, para poder acceder a el desde la vista de la web, lo que se debe hacer es ir a
 * http://localhost:8888/index.php?r=libros
 * 
 */



class LibrosController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                //para controlar el acceso a la informacion
                'access' => [
                    'class' => AccessControl::className(),
                    //se le agrega la regla de que si no esta logueado no puede ver este contenido
                    'rules' =>[
                        [
                            'allow' => 'true',
                            'roles' => ['@']
                        ]
                    ]
                ],
            
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Libros models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LibrosSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Libros model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Libros model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Libros();

        $this->subirFoto($model);


        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Libros model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $this->subirFoto($model);

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Libros model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        //se coloca modelo para poder usarlo en el if
        $model=$this->findModel($id);
        //se busca si el archivo existe en la carpeta uploads desde el modelo y la imagen para poder borrar
        if(file_exists($model->imagen)){
            unlink($model->imagen);
        }
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Libros model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Libros the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Libros::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    //se crea la funcion subir foto para guardar lo que se suba
    protected function subirFoto(Libros $model){
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                //para subir la imagen
                $model->archivo=UploadedFile::getInstance($model, 'archivo');

                if($model->validate()){
                    if($model->archivo){ 
                        //para validar si ya hay un archivo adjunto y lo pueda borrar  
                        if(file_exists($model->imagen)){
                            unlink($model->imagen);
                        }
                        //para generar la ruta donde se va guardar la imagen, adjuntarle la hora de carga para que no haya nombres repetidos, mantener el nombre original y adjuntar la extension del archivio
                        $rutaArchivo='uploads/'.time()."_".$model->archivo->baseName.".".$model->archivo->extension;
                        
                        //se guarda la ruta del archivo
                        if($model->archivo->saveAs($rutaArchivo)){
                            $model->imagen=$rutaArchivo;
                        }
                    }
                    
                }

                //se ejecuta del modelo el metodo save para que todos los datos se guarden
            if($model->save(false)){
                return $this->redirect(['index']); //index es la lista donde se van a mostrar los libros
            }   
                
            }
        } else {
            $model->loadDefaultValues();
        }

    }
}
