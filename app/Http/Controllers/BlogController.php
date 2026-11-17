<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Image;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'project'])->orderByDesc('created_at');

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $blogs = $query->paginate(10)->withQueryString();

        return view('blog.index', compact('blogs'));
    }

    public function byAuthor($id)
    {
        $author = User::findOrFail($id);

        $blogs = Blog::with(['user', 'project'])
            ->where('user_id', $id)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('blog.by-author', compact('author', 'blogs'));
    }

    public function show(int $id)
    {
        $blog = Blog::with(['images', 'user', 'project'])->findOrFail($id);

        $comments = $blog->comments()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->paginate(5);

        $canCreateProject = false;

        return view('blog.view', compact('blog', 'comments', 'canCreateProject'));
    }

    public function create(Request $request)
    {
        $project = null;
        $projectId = $request->input('project_id') ?? old('project_id');

        if ($projectId) {
            $project = Project::with(['owners', 'editors'])->findOrFail($projectId);

            if (!$project->canManagePosts(auth()->user())) {
                return redirect()
                    ->route('projects.view', $project->id)
                    ->with('error', 'Only project owners or editors can create posts for this project.');
            }
        }

        return view('blog.create', compact('project'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $project = null;
        if (!empty($validated['project_id'])) {
            $project = Project::with(['owners', 'editors'])->findOrFail($validated['project_id']);

            if (!$project->canManagePosts(auth()->user())) {
                return redirect()
                    ->route('projects.view', $project->id)
                    ->with('error', 'Only project owners or editors can create posts for this project.');
            }
        }

        $blog = Blog::create([
            'title'      => $validated['title'],
            'content'    => $validated['content'],
            'user_id'    => auth()->id(),
            'project_id' => $project?->id,
        ]);

        $content = $this->processPendingImages($blog, $validated['content'], 'autoloaded');
        $blog->update(['content' => $content]);

        session()->forget('pending_images');

        if ($project) {
            return redirect()
                ->route('projects.view', $project->id)
                ->with('success', 'Project post published!');
        }

        return redirect()
            ->route('blog.view', ['id' => $blog->id])
            ->with('success', 'Published!');
    }

    public function confirmDelete($id)
    {
        $blog = Blog::with('project.owners')->findOrFail($id);

        if (!$this->canModifyBlog($blog)) {
            return redirect()->route('blog.index')->with('error', 'You are not allowed to delete this post.');
        }

        return view('blog.confirm-delete', compact('blog'));
    }

    public function destroy($id)
    {
        $blog = Blog::with('project.owners')->findOrFail($id);

        if (!$this->canModifyBlog($blog)) {
            return redirect()->route('blog.index')->with('error', 'Only the author, project owner, or admin can delete.');
        }

        $projectId = $blog->project_id;
        $blog->delete();

        if ($projectId) {
            return redirect()
                ->route('projects.view', $projectId)
                ->with('success', 'Project post deleted.');
        }

        return redirect()->route('blog.index')->with('success', 'Blog post deleted.');
    }

    public function edit($id)
    {
        $blog = Blog::with('project.owners')->findOrFail($id);

        if (!$this->canModifyBlog($blog)) {
            return redirect()->route('blog.index')->with('error', 'Only the author, project owner, or admin can edit.');
        }

        session(['editing_blog_id' => $blog->id]);

        return view('blog.edit', compact('blog'));
    }

    public function update(Request $request, $id = null)
    {
        $blogId = $id ?? session('editing_blog_id');

        if (!$blogId) {
            return redirect()->route('blog.index')->with('error', 'No blog in session. Edit session expired.');
        }

        $blog = Blog::with('project.owners')->findOrFail($blogId);

        if (!$this->canModifyBlog($blog)) {
            return redirect()->route('blog.index')->with('error', 'You are not authorized to update this post.');
        }

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $content = $this->processPendingImages($blog, $validated['content'], 'updated');

        $blog->update([
            'title'   => $validated['title'],
            'content' => $content,
        ]);

        session()->forget(['pending_images', 'editing_blog_id']);

        return redirect()->route('blog.view', $blog->id)->with('success', 'Updated!');
    }

    public function dashboard(Request $request)
    {
        $title = $request->input('title');
        $author = $request->input('author');

        $blogs = Blog::with(['user', 'project'])
            ->when($title, fn($q) => $q->where('title', 'like', "%{$title}%"))
            ->when($author, fn($q) => $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$author}%")))
            ->latest()
            ->paginate(10);

        return view('dashboard.posts', compact('blogs', 'title', 'author'));
    }

    /**
     * Move staged temp images from public storage into permanent blog-images storage
     * and rewrite temporary URLs inside the Markdown content.
     */
    protected function processPendingImages(Blog $blog, string $content, string $alt = 'autoloaded'): string
    {
        $disk = Storage::disk('public');

        foreach (session('pending_images', []) as $tempPath) {
            if (!$disk->exists($tempPath)) {
                continue;
            }

            $filename = basename($tempPath);
            $newPath = 'blog-images/' . $filename;

            $disk->move($tempPath, $newPath);

            Image::create([
                'path'    => $newPath,
                'alt'     => $alt,
                'blog_id' => $blog->id,
            ]);

            $finalUrl = asset('storage/' . $newPath);

            $content = str_replace(
                [asset('storage/' . $tempPath), asset($tempPath)],
                $finalUrl,
                $content
            );
        }

        return $content;
    }

    /**
     * Check if the authenticated user can edit or delete a blog post.
     */
    protected function canModifyBlog(Blog $blog): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        return $user->id === $blog->user_id
            || $user->isAdmin()
            || ($blog->project && $blog->project->owners->contains($user->id));
    }
}
