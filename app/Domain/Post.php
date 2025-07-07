<?php

namespace App\Domain;

use App\Exception\DomainException;
use Ausi\SlugGenerator\SlugGenerator;

class Post {
    private ?int $id;
    private int $user_id;
    private int $category_id;
    private string $title;
    private string $body;
    private string $thumbnail;
    private string $slug;
    private array $tags;
    private int $is_draft;
    private int $is_published;
    private string $is_approved;
    private string $created_at;
    private string $updated_at;

    private function __construct(
        ?int $id,
        int $user_id,
        int $category_id,
        string $title,
        string $body,
        string $thumbnail,
        string $slug,
        array $tags,
        int $is_draft,
        int $is_published,
        string $is_approved,
        string $created_at,
        string $updated_at
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->setCategoryId($category_id);
        $this->setTitle($title);
        $this->setBody($body);
        $this->setThumbnail($thumbnail);
        $this->slug = $slug;
        $this->setTags($tags);
        $this->is_draft = $is_draft;
        $this->is_published = $is_published;
        $this->is_approved = $is_approved;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    // set from database
    // have to match with assoc array from repo
    public static function fromArray(array $data): self {
        return new self(
            $data['id'],
            $data['user_id'],
            $data['category_id'],
            $data['title'],
            $data['body'],
            $data['thumbnail'],
            $data['slug'],
            json_decode($data['tags']),
            $data['is_draft'],
            $data['is_published'],
            $data['is_approved'],
            $data['created_at'],
            $data['updated_at']
        );
    }

    public static function createPost(
        int $user_id,
        int $category_id,
        string $title,
        string $body,
        string $thumbnail,
        array $tags
    ): self {
        $timeStamp = date('Y-m-d H:i:s');
        return new self(
            null,
            $user_id,
            $category_id,
            $title,
            $body,
            $thumbnail,
            self::generateSlug($title), 
            $tags,
            1,
            0,
            "pending", 
            $timeStamp,
            $timeStamp
        );
    }

    public function updatePost(
        int $category_id,
        string $title,
        string $body,
        string $thumbnail,
        array $tags 
    ): void 
    {
        if ($this->is_published == 1) {
            throw new DomainException("Tidak bisa edit post yang terpublish");
        }
        $this->setCategoryId($category_id);
        $this->setTitle($title);
        $this->setBody($body);
        $this->setThumbnail($thumbnail);
        $this->setTags($tags);
        $this->setSlug($title);
        $this->pending();
        $this->toDraft();
        $this->updateTimestamp();
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->user_id; }
    public function getCategoryId(): int { return $this->category_id; }
    public function getTitle(): string { return $this->title; }
    public function getBody(): string { return $this->body; }
    public function getThumbnail(): string { return $this->thumbnail; }
    public function getSlug(): string { return $this->slug; }
    public function getTags(): array { return $this->tags; }
    public function isDraft(): int { return $this->is_draft; }
    public function isPublished(): int { return $this->is_published; }
    public function isApproved(): string { return $this->is_approved; }
    public function getCreatedAt(): string { return $this->created_at; }
    public function getUpdatedAt(): string { return $this->updated_at; }

    public function setCategoryId(int $category_id): void {
        if (empty($category_id)) {
            throw new DomainException("categoryId tidak boleh kosong");
        }
        if (!is_numeric($category_id) || $category_id < 1) {
            throw new DomainException("categoryId harus angka");
        }
        $this->category_id = $category_id;
    }

    public function setTitle(string $title): void {
        if (empty($title)) {
            throw new DomainException("Title tidak boleh kosong");
        }
        $this->title = $title;
    }

    public function setBody(string $body): void {
        if (empty($body)) {
            throw new DomainException("Body tidak boleh kosong");
        }
        $this->body = $body;
    }

    public function setThumbnail(string $thumbnail): void {
        $this->thumbnail = $thumbnail;
    }
    
    public function setSlug(string $title): void {
        $this->slug = self::generateSlug($title);
    }

    public function setTags(array $tags): void { 
        if (!is_array($tags)) {
            throw new DomainException("Tags harus array");
        }
        if (count($tags) > 3) {
            throw new DomainException("Tags maksimal 3");
        }
        foreach ($tags as $key => $tag) {
            if (!is_string($tag)) {
                throw new DomainException("Setiap tag harus string");
            }
            if (strlen($tag) > 10) {
                throw new DomainException("Setiap tag maksimal 10 karakter");
            }
        }
        $this->tags = $tags;
    }

    // buisness
    public function requestPublish(): void 
    {
        if ($this->is_published == 1) {
            throw new DomainException("Post sudah dipublish");
        }
        if ($this->is_draft == 0) {
            throw new DomainException("Post sudah diajukan");
        }

        $this->is_draft = 0;
        $this->is_published = 0;
        $this->pending();
    }

    public function publish(): void {
        if ($this->is_published == 1) {
            throw new DomainException("Post sudah dipublish");
        }
        $this->is_published = 1;
        $this->is_draft = 0;
    }

    public function unpublish(): void {
        if ($this->is_published == 0) {
            throw new DomainException("Post belum dipublish");
        }
        $this->toDraft();
    }

    public function unRequestPublish(): void {
        if ($this->is_draft == 1) {
            throw new DomainException("Post belum diajukan");
        }
        if ($this->is_published == 1) {
            throw new DomainException("Post sudah dipublish");
        }
        $this->toDraft();
    }

    private function toDraft(): void {
        $this->is_draft = 1;
        $this->is_published = 0;
    }

    public function approve(): void {
        if ($this->is_approved != "pending" || $this->is_draft != 0) {
            throw new DomainException("Post harus berada di tahap request untuk disetujui");
        }
        $this->is_approved = "approved";
    }
    
    public function pending(): void {
        $this->is_approved = "pending";
    }

    public function reject(): void {
        if ($this->is_draft == 1) {
            throw new DomainException("Tidak bisa reject draft");
        }
        self::toDraft();
        $this->is_approved = "reject";
    }

    public function isAllowDelete(): void
    {
        if ($this->isPublished() == 1) {
            throw new DomainException("Tidak bisa hapus post terpublish");
        } 
    }

    private function updateTimestamp(): void {
        $this->updated_at = date("Y-m-d H:i:s");
    }

    static function generateSlug($string): string
    {
      $generator = new SlugGenerator();
      return $generator->generate($string); 
    }

}