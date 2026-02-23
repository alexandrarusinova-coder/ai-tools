<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\Category;
use App\Models\Role;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ToolsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $roles = Role::all();
        if ($categories->isEmpty() || $roles->isEmpty()) {
            $this->command->warn('Run DatabaseSeeder first (categories and roles required).');
            return;
        }

        $tools = [
            [
                'name' => 'ChatGPT',
                'link' => 'https://chat.openai.com',
                'documentation_link' => 'https://platform.openai.com/docs',
                'description' => 'Генеритивен AI чатбот от OpenAI за разговори, писане и анализ.',
                'how_to_use' => 'Отворете сайта, регистрирайте се и пишете въпроси или задачи в чата.',
                'tags' => 'chatgpt, llm, openai, chatbot',
                'cat_index' => 2,
                'role_index' => [0, 1],
            ],
            [
                'name' => 'GitHub Copilot',
                'link' => 'https://github.com/features/copilot',
                'documentation_link' => 'https://docs.github.com/en/copilot',
                'description' => 'AI асистент за програмиране, интегриран в редактори като VS Code.',
                'how_to_use' => 'Инсталирайте разширението, отворете файл и започнете да пишете – Copilot предлага код.',
                'tags' => 'copilot, code, github, ai',
                'cat_index' => 1,
                'role_index' => [0, 4],
            ],
            [
                'name' => 'Claude',
                'link' => 'https://claude.ai',
                'documentation_link' => 'https://docs.anthropic.com',
                'description' => 'AI асистент от Anthropic за анализ, писане и разговори.',
                'how_to_use' => 'Влезте в уеб интерфейса и задавайте въпроси или давайте задачи за текст и код.',
                'tags' => 'claude, anthropic, llm, chatbot',
                'cat_index' => 2,
                'role_index' => [0, 1, 2],
            ],
            [
                'name' => 'DALL-E',
                'link' => 'https://openai.com/dall-e-2',
                'documentation_link' => 'https://platform.openai.com/docs/guides/images',
                'description' => 'Генериране на изображения от текстово описание от OpenAI.',
                'how_to_use' => 'Опишете желаното изображение на английски и генераторът създава картинки.',
                'tags' => 'dall-e, image, openai, generative',
                'cat_index' => 3,
                'role_index' => [3, 1],
            ],
            [
                'name' => 'Notion AI',
                'link' => 'https://www.notion.so/product/ai',
                'documentation_link' => 'https://www.notion.so/help/guides/notion-ai',
                'description' => 'AI инструменти в Notion за бележки, резюмета и писане.',
                'how_to_use' => 'В Notion страница изберете текст и ползвайте AI за резюме, продължение или превод.',
                'tags' => 'notion, productivity, writing',
                'cat_index' => 4,
                'role_index' => [0, 1, 3],
            ],
            [
                'name' => 'Cursor',
                'link' => 'https://cursor.com',
                'documentation_link' => 'https://docs.cursor.com',
                'description' => 'Редактор за код с вградена AI помощ за генериране и рефакторинг.',
                'how_to_use' => 'Инсталирайте Cursor, отворете проект и ползвайте чат или inline предложения за код.',
                'tags' => 'cursor, code, ide, ai',
                'cat_index' => 1,
                'role_index' => [0],
            ],
            [
                'name' => 'Midjourney',
                'link' => 'https://www.midjourney.com',
                'documentation_link' => 'https://docs.midjourney.com',
                'description' => 'Генериране на изображения от текст чрез Discord бот.',
                'how_to_use' => 'Влезте в Discord сървъра на Midjourney и изпращайте промпти в съответния канал.',
                'tags' => 'midjourney, image, art, generative',
                'cat_index' => 3,
                'role_index' => [3, 1],
            ],
            [
                'name' => 'Jasper',
                'link' => 'https://www.jasper.ai',
                'documentation_link' => 'https://www.jasper.ai/help',
                'description' => 'AI платформа за маркетинг текстове, блогове и реклами.',
                'how_to_use' => 'Изберете шаблон или тип съдържание, въведете контекст и генерирайте варианти.',
                'tags' => 'jasper, marketing, writing, productivity',
                'cat_index' => 4,
                'role_index' => [1, 3],
            ],
            [
                'name' => 'Hugging Face',
                'link' => 'https://huggingface.co',
                'documentation_link' => 'https://huggingface.co/docs',
                'description' => 'Платформа с модели, датасети и пространства за ML и NLP.',
                'how_to_use' => 'Разгледайте модели и приложения, тествайте в браузъра или интегрирайте чрез API.',
                'tags' => 'huggingface, ml, nlp, models',
                'cat_index' => 0,
                'role_index' => [0, 2],
            ],
            [
                'name' => 'Replit AI',
                'link' => 'https://replit.com',
                'documentation_link' => 'https://docs.replit.com',
                'description' => 'Онлайн IDE с AI за генериране на код и отстраняване на грешки.',
                'how_to_use' => 'Създайте проект, отворете файл и ползвайте AI за допълване на код или обяснения.',
                'tags' => 'replit, code, ide, education',
                'cat_index' => 1,
                'role_index' => [0, 4],
            ],
        ];

        foreach ($tools as $data) {
            $catIdx = $data['cat_index'] ?? 0;
            $roleIdx = $data['role_index'] ?? [0];
            unset($data['cat_index'], $data['role_index']);

            $tags = $data['tags'] ?? '';
            unset($data['tags']);

            $tool = Tool::create([
                'name' => $data['name'],
                'link' => $data['link'],
                'description' => $data['description'],
                'how_to_use' => $data['how_to_use'],
                'real_examples' => null,
                'documentation_link' => $data['documentation_link'] ?? null,
                'image' => null,
            ]);

            $tool->categories()->attach($categories->get($catIdx)->id);
            foreach ($roleIdx as $r) {
                $tool->roles()->attach($roles->get($r)->id);
            }

            $ids = [];
            foreach (array_filter(array_map('trim', explode(',', $tags))) as $name) {
                $tag = Tag::firstOrCreate(['name' => $name]);
                $ids[] = $tag->id;
            }
            $tool->tags()->sync($ids);
        }
    }
}
