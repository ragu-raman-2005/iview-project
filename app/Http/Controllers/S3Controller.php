<?php

namespace App\Http\Controllers;

use App\Helpers\FileHelper;
use App\Services\S3Service;
use Illuminate\Http\Request;

class S3Controller extends Controller
{
    protected S3Service $s3;

    public function __construct(S3Service $s3)
    {
        $this->s3 = $s3;
    }

    /**
     * Resolve a file path to the correct viewable URL.
     * GET /file-url?path=upload/invoice_document/44/file.pdf
     *
     * Returns:
     *   { "url": "https://..." }   — presigned S3 URL when AWS_AVAILABLE=1
     *   { "url": "https://..." }   — asset() URL when AWS_AVAILABLE=0
     */
    public function fileUrl(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        return response()->json(['url' => FileHelper::resolveUrl($request->input('path'))]);
    }

    /**
     * Upload a file to S3 using the same key as the local path.
     * POST /s3/upload  (multipart: file + s3_key)
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file'   => 'required|file',
            's3_key' => 'required|string',
        ]);

        $key = $this->s3->upload($request->file('file'), $request->input('s3_key'));
        return response()->json(['s3_key' => $key]);
    }

    /**
     * Return a 6-day presigned URL for the given S3 key.
     * GET /s3/presigned-url?s3_key=upload/invoice_document/44/file.pdf
     */
    public function presignedUrl(Request $request)
    {
        $request->validate(['s3_key' => 'required|string']);
        return response()->json(['url' => $this->s3->presignedUrl($request->input('s3_key'))]);
    }

    /**
     * Stream/download a file from S3 or local storage depending on AWS_AVAILABLE.
     * GET /s3/download?path=upload/invoice_document/44/file.pdf
     */
    public function download(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path     = $request->input('path');
        $filename = basename($path);

        if (!FileHelper::s3Enabled()) {
            $localFile = FileHelper::findLocalFile($path) ?? public_path($path);
            return response()->download($localFile, $filename);
        }

        $result = $this->s3->getObjectResult($path);
        return response((string) $result['Body'], 200, [
            'Content-Type'        => $result['ContentType'] ?? 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
