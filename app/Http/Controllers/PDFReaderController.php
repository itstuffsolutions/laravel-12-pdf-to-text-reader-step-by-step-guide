<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\PdfToText\Pdf;

class PDFReaderController extends Controller
{
    public function index()
    {
        return view('pdf_upload_file');
    }

    public function readPDF(Request $request)
    {
        // Validate the file
        $request->validate([
            'pdf_file' => 'required|mimes:pdf|max:2048',
        ]);

        // Upload the file
        if ($request->file('pdf_file')) {
            $file = $request->file('pdf_file');

            $filename = time() . '.' . $file->getClientOriginalExtension();
           
            $file->move(public_path('pdfs'), $filename);
            $path = public_path('pdfs/'.$filename);

            // Read the PDF file content
            $text = (new Pdf('C:\\poppler\\Library\\bin\\pdftotext.exe'))
            ->setPdf($path)
            ->text();

            // Display the extracted text content
            return view('result', compact('text'));
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
