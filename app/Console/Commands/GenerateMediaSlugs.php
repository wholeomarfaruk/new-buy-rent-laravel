<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Media;
use Illuminate\Support\Str;

class GenerateMediaSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:generate-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for existing media records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mediaRecords = Media::whereNull('slug')->get();
        
        $this->info('Generating slugs for ' . $mediaRecords->count() . ' media records...');
        
        foreach ($mediaRecords as $media) {
            $slug = Str::slug($media->short_title);
            
            // Ensure uniqueness
            $originalSlug = $slug;
            $counter = 1;
            while (Media::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            $media->update(['slug' => $slug]);
            $this->line('Generated slug for "' . $media->short_title . '": ' . $slug);
        }
        
        $this->info('Slug generation completed!');
    }
}
