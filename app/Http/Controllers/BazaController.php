<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\Post;
use App\Models\Comment;

class BazaController extends Controller
{
    public function showAllAuthors(){
        $authors = Author::all();
        return view("data.baza_authors", ['authors' => $authors]);
    }

    public function showAllPosts(){
        $posts = Post::all();
        return view("data.baza_posts", ['posts' => $posts]);
    }

    public function showAllComments(){
        $comments = Comment::all();
        return view("data.baza_comments", ['comments' => $comments]);
    }

    public function showAll(){
        $authors = Author::all();
        $posts = Post::all();
        $comments = Comment::all();
        return view("data.baza_posts", ['authors' => $authors,'comments' => $comments, 'posts' => $posts]);
    }

    public function addAuthor(Request $request){
        $author = new Author;
        $author->name = $request->input('name');
        $author->email = $request->input('email');
        $author->save();

        return redirect()->route('pages.baza')->with('success', 'Rekord został dodany do bazy danych.');
    }

    public function addPost(Request $request){
        $post = new Post;
        $post->id_author = $request->input('id_author');
        $post->title = $request->input('title');
        $post->content = $request->input('content');
        $post->save();

        return redirect()->route('pages.baza')->with('success', 'Rekord został dodany do bazy danych.');
    }

    public function addComment(Request $request){
        $comment = new Comment;
        $comment->id_author = $request->input('id_author');
        $comment->id_post = $request->input('id_post');
        $comment->content = $request->input('content');
        $comment->save();

        return redirect()->route('pages.baza')->with('success', 'Rekord został dodany do bazy danych.');
    }

    public function deleteAuthor(Request $request){
        $recordId = $request->input('record_id');
        $author = Author::find($recordId);

        if (!$author) {
            return redirect()->route('pages.crud')->with('error', 'Rekord o podanym ID nie istnieje.');
        }

        $author->delete();

        return redirect()->route('pages.baza')->with('success', 'Rekord został usunięty z bazy danych.');
    }

    public function updateAuthor(Request $request){
        $recordId = $request->input('update_id');
        $field = $request->input('field');
        $author = Author::find($recordId);

        if (!$author) {
            return redirect()->route('pages.crud')->with('error', 'Rekord o podanym ID nie istnieje.');
        }
        if ($field == 1){
            $author->name = $request->input('update');
        }
        if ($field == 2){
            $author->email = $request->input('update');
        }
        $author->save();

        return redirect()->route('pages.baza')->with('success', 'Rekord został zaktualizowany.');
    }

    public function deletePost(Request $request){
        $recordId = $request->input('record_id');
        $post = Post::find($recordId);

        if (!$post) {
            return redirect()->route('pages.crud')->with('error', 'Rekord o podanym ID nie istnieje.');
        }

        $post->delete();

        return redirect()->route('pages.baza')->with('success', 'Rekord został usunięty z bazy danych.');
    }

    public function updatePost(Request $request){
        $recordId = $request->input('update_id');
        $field = $request->input('field');
        $post = Post::find($recordId);

        if (!$post) {
            return redirect()->route('pages.crud')->with('error', 'Rekord o podanym ID nie istnieje.');
        }
        if ($field == 1){
            $post->id_author = $request->input('update');
        }
        if ($field == 2){
            $post->title = $request->input('update');
        }
        if ($field == 3){
            $post->content = $request->input('update');
        }
        $post->save();

        return redirect()->route('pages.baza')->with('success', 'Rekord został zaktualizowany.');
    }
}
