<?php

namespace App\Repositories\Documents;

interface DocumentRepositoryInterface
{
    /**
     * Get's a post by it's ID
     *
     * @param int
     */
    public function find($id);

    /**
     * Get's all categories.
     *
     * @return mixed
     */
    //public function all();

    /**
     * Update or create Documents
     *
     * @return mixed
     */
    public function create($request);
    /**
     * Destory Documents
     *
     * @return mixed
     */
    public function destroy($request,$id);

    /**
     * Document Review
     *
     * @return mixed
     */
    public function reviewDocuments($id);

    public function addToArchiveDocument($id);
    public function addToDocumentList($id);

    public function generateDocId();
}
