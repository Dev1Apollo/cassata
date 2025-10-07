<?php

	function cloudinaryMediaUpload($file,$folder){
		$result = \Cloudinary::upload($file->getRealPath(), [
	        'folder'         => $folder,
	        'transformation' => [
	            'quality' => 'auto',
	        ]
	    ]);
	    $cloudinary_id = $result->getPublicId();
	    $path = $result->getSecurePath();
        $extract = explode('upload/',$path);
        return array('cloudinary_id'=>$cloudinary_id,'filename'=>$extract[1]);
	}

	function cloudinaryDestroyMedia($id){
		\Cloudinary::destroy($id);
	}

?>