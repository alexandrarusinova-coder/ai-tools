<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

class DocumentationLinksSeeder extends Seeder
{
    /** Добавя официални линкове за документация към старите инструменти */
    public function run(): void
    {
        $links = [
            'ChatGPT'        => 'https://platform.openai.com/docs',
            'GitHub Copilot' => 'https://docs.github.com/en/copilot',
            'Claude'         => 'https://docs.anthropic.com',
            'DALL-E'         => 'https://platform.openai.com/docs/guides/images',
            'Notion AI'      => 'https://www.notion.so/help/guides/notion-ai',
            'Cursor'         => 'https://docs.cursor.com',
            'Midjourney'     => 'https://docs.midjourney.com',
            'Jasper'         => 'https://www.jasper.ai/help',
            'Hugging Face'   => 'https://huggingface.co/docs',
            'Replit AI'      => 'https://docs.replit.com',
        ];

        foreach ($links as $name => $url) {
            Tool::where('name', $name)->update(['documentation_link' => $url]);
        }
    }
}
