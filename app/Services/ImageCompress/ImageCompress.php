<?php

namespace App\Services\ImageCompress;

use App\Jobs\CompressImageJob;
use \Illuminate\Support\Facades\Storage;

class ImageCompress
{
	/**
	 * @return string
	 */
	public function compress(string $imageName, int $imageWidth): string
	{
		$imagePath = Storage::disk('public')->path($imageName);
		$imageNewName = str_replace('.', "_{$imageWidth}.", $imageName);
		$imageNewPath = str_replace('.', "_{$imageWidth}.", $imagePath);

		if (Storage::disk('public')->exists($imageNewName)) {
			return Storage::disk('public')->url($imageNewName);
		}

		try {
			$im = new \Gumlet\ImageResize($imagePath);
			$im->resizeToWidth($imageWidth);
			$im->save($imageNewPath);
			CompressImageJob::dispatch($imageNewPath);
			return Storage::disk('public')->url($imageNewName);
		} catch (\Exception $e) {
		}

		return Storage::disk('public')->url($imageName);
	}


	function __construct() {}
}
