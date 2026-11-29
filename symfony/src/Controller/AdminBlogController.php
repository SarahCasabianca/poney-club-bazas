<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\Image;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/blog', name: 'app_admin_blog_')]
class AdminBlogController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    // Load the articles and categories shown in the admin blog.
    public function index(ArticleRepository $articles): Response
    {
        return $this->render('admin/blog/index.html.twig', [
            'articles' => $articles->findAllForBlog(),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    // Create an article from the submitted form.
    public function new(Request $request, CategoryRepository $categories, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $article = new Article();
        $article->setDate(new \DateTime());
        return $this->form($request, $article, $categories, $em, $slugger, 'new');
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\\d+'])]
    // Update the selected article with the submitted values.
    public function edit(Article $article, Request $request, CategoryRepository $categories, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        return $this->form($request, $article, $categories, $em, $slugger, 'edit');
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // Remove the selected article after checking the request token.
    // Remove the selected resource.
    public function delete(Article $article, Request $request, EntityManagerInterface $em): Response
    {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('delete_article_'.$article->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        $em->remove($article);
        $em->flush();
        $this->addFlash('success', 'L’article et ses commentaires ont été supprimés.');
        return $this->redirectToRoute('app_admin_blog_index');
    }

    #[Route('/categories', name: 'categories', methods: ['GET', 'POST'])]
    // Manage the blog categories from one page.
    public function categories(Request $request, CategoryRepository $categories, EntityManagerInterface $em): Response
    {
        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('blog_categories', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }
            $name = trim((string) $request->request->get('name', ''));
            // Check this condition before continuing.
            if ($name === '' || mb_strlen($name) > 100) {
                $this->addFlash('error', 'Le nom de la catégorie est obligatoire (100 caractères maximum).');
            } elseif ($categories->findOneBy(['name' => $name])) {
                $this->addFlash('error', 'Cette catégorie existe déjà.');
            } else {
                $category = new Category();
                $category->setName($name);
                $em->persist($category);
                $em->flush();
                $this->addFlash('success', 'La catégorie a été ajoutée.');
            }
            return $this->redirectToRoute('app_admin_blog_categories');
        }
        return $this->render('admin/blog/categories.html.twig', ['categories' => $categories->findBy([], ['name' => 'ASC'])]);
    }

    #[Route('/categories/{id}/supprimer', name: 'category_delete', methods: ['POST'], requirements: ['id' => '\\d+'])]
    // Delete a category only when the request is valid.
    // Remove the selected resource.
    public function deleteCategory(Category $category, Request $request, EntityManagerInterface $em): Response
    {
        // Check this condition before continuing.
        if (!$this->isCsrfTokenValid('delete_blog_category_'.$category->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
        // Check this condition before continuing.
        if ($category->getArticles()->count() > 0) {
            $this->addFlash('error', 'Cette catégorie est utilisée par un ou plusieurs articles. Réaffectez-les avant de la supprimer.');
        } else {
            $em->remove($category);
            $em->flush();
            $this->addFlash('success', 'La catégorie a été supprimée.');
        }
        return $this->redirectToRoute('app_admin_blog_categories');
    }

    // Build the shared article form used for creation and editing.

    private function form(Request $request, Article $article, CategoryRepository $categories, EntityManagerInterface $em, SluggerInterface $slugger, string $mode): Response
    {
        $categoryList = $categories->findBy([], ['name' => 'ASC']);
        // Check this condition before continuing.
        if (!$categoryList) {
            $this->addFlash('error', 'Ajoutez d’abord une catégorie de blog.');
            return $this->redirectToRoute('app_admin_blog_categories');
        }
        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('admin_article_form', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }
            $title = trim((string) $request->request->get('title', ''));
            $content = trim((string) $request->request->get('content', ''));
            $category = $categories->find($request->request->getInt('category'));
            $dateValue = (string) $request->request->get('date', '');
            $date = \DateTime::createFromFormat('Y-m-d\\TH:i', $dateValue);
            // Check this condition before continuing.
            if ($title === '' || mb_strlen($title) > 255 || $content === '' || !$category || !$date) {
                $this->addFlash('error', 'Vérifiez le titre, le contenu, la date et la catégorie.');
            } else {
                $article->setTitle($title)->setContent($content)->setCategory($category)->setDate($date);
                $file = $request->files->get('image');
                // Check this condition before continuing.
                if ($file instanceof UploadedFile) {
                    // Check this condition before continuing.
                    if (!$file->isValid() || !in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true) || $file->getSize() > 5 * 1024 * 1024) {
                        $this->addFlash('error', 'Choisissez une image JPG, PNG, WEBP ou GIF de 5 Mo maximum.');
                        return $this->render('admin/blog/form.html.twig', ['article' => $article, 'categories' => $categoryList, 'mode' => $mode]);
                    }
                    $directory = $this->getParameter('kernel.project_dir').'/public/uploads/blog';
                    // Check this condition before continuing.
                    if (!is_dir($directory)) { mkdir($directory, 0775, true); }
                    $filename = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.bin2hex(random_bytes(5)).'.'.$file->guessExtension();
                    $file->move($directory, $filename);
                    $image = $article->getImages()->first() ?: new Image();
                    $image->setPath('/uploads/blog/'.$filename)->setPosition(1);
                    $article->addImage($image);
                    $em->persist($image);
                }
                $em->persist($article);
                $em->flush();
                $this->addFlash('success', $mode === 'new' ? 'L’article a été créé.' : 'L’article a été modifié.');
                return $this->redirectToRoute('app_admin_blog_index');
            }
        }
        return $this->render('admin/blog/form.html.twig', ['article' => $article, 'categories' => $categoryList, 'mode' => $mode]);
    }
}
