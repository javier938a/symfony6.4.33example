<?php

namespace App\Controller;

use App\Entity\DatosUser;
use App\Entity\Post;
use App\Entity\User;
use App\Form\PostType;
use App\Repository\PostRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    private $en;
    /**
     * @param $en
     */


    public function __construct(EntityManagerInterface $en) {
        $this->en=$en;
    }
    
    #[Route('/post', name: 'app_post')]
    public function index(Request $request):Response
    {
        $post = new Post();
        $form=$this->createForm(PostType::class, $post);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $this->en->persist($post);
            $this->en->flush();
            return $this->redirectToRoute('app_post');
        }
        return $this->render(
            "post/index.html.twig",
            [
                'form'=>$form->createView()
            ]
        );
    }

    #[Route('/guardar_post', name:'guardar_post', options: ['expose' => true])]
    public function guardar_post(Request $request):Response{

        if($request->isXmlHttpRequest()){
            $correo=$request->get('correo');
            $descripcion=$request->get('descripcion');
            $datosUser= new DatosUser($correo, $descripcion);
            $this->en->persist($datosUser);
            $this->en->flush();

        }else{
            throw new Exception("Estas tratado de hackearme");
        }
        
        return new JsonResponse(['success'=>true]);
    }

    #[Route('/post/{id}', name:"app2_post")]
    public function index2($id):Response{
        /**
         * lo que hace es encontrar uno o varios objetos de mi base de datos
         * dependiendo de algunos parametros
         * findBy(["id"=>1,"descripcion"=>"ddshdsh"],condiciones o criterio de busqueda
         * ['id'=>'DESC'], orden
         * 10, limite
         * 0) offset
         * 
         * */
        
        $post0=$this->en->getRepository(Post::class)->find($id);//solo retorna un elemento o sea el del id especificado
        $postall=$this->en->getRepository((Post::class))->findAll();
        /**
         * Lo que hace findBy es encontrar 1 o varios objetos de mi 
         * base de datos dependiendo de algunos parametros
         * 
         */
        $post=$this->en->getRepository(Post::class)->findBy([
            "id"=>1, 
            "descripcion"=>"Este es mi primer Post"
        ]);
        /**
         * Encontrar uno objeto por un criterio de busqueda
         * devuelve solo 1 elemento por uno o varios criterios de busqueda
         * es la diferencia entre findBy() que debuelve varios o sea un arreglo
         * findByOneBy(['id'=>1]) esto devuelve solo una entidad
         */
        $post3=$this->en->getRepository(Post::class)->findOneBy(['id'=>1]);
        /**
         * funcion del repositorio personalizado
         */
        $custon_post=$this->en->getRepository(Post::class)->findPost2($id);
        return $this->render('post/index.html.twig', [
            'postall'=>$postall,
            'post0'=>$post0,
            "post"=>$post,
            "post3"=>$post3,
            'custom_post'=>$custon_post
        ]);
    }
    #[Route('/insert/post', name: 'insert_post')]
    public function insertPost(){
        $post = new Post("hola", "modo", "este es un post de ejemplo hola","hola.png","www.ejemplo.com");
        $user=$this->en->getRepository(User::class)->find(1);
        $post->setUser($user);
        $this->en->persist($post);
        $this->en->flush();
        return new JsonResponse(["success"=>true]);
    }
    #[Route('/update/{id}', name:'update_post')]
    public function updatePost($id){
        $post = $this->en->getRepository(Post::class)->find($id);
        $post->setTitle("Mi nuevo titulo");
        $this->en->flush();
        return new JsonResponse(['success'=>true]);
    }
    #[Route('/delete/{id}', name:'delete_post')]
    public function deletePost($id){
        $post=$this->en->getRepository(Post::class)->find($id);
        $this->en->remove($post);
        $this->en->flush();
        return new JsonResponse(['success'=>true]);
    }

}
