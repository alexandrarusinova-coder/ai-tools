<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Tag;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tools = [
            [
                'name' => 'Gemini',
                'link' => 'https://gemini.google.com',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Gemini',
                'documentation_link' => 'https://ai.google.dev/docs',
                'categories' => ['Generative AI', 'Chatbot'],
                'roles' => ['Software Engineer', 'Product Manager', 'Data Scientist', 'Designer'],
                'tags' => ['llm', 'google', 'multimodal', 'chatbot', 'ai-assistant'],
                'description' => 'AI модел от Google за текст, изображения и код. Поддържа разговори, генерация на съдържание и анализ.',
                'how_to_use' => 'Отворете gemini.google.com, влезте с Google акаунт и започнете разговор. Можете да прикачвате снимки и да искате код, обобщения или анализ.',
                'real_examples' => "Обобщаване на документ: 'Обобщи този PDF в 5 точки.'\nГенериране на код: 'Напиши Python скрипт за парсване на CSV.'",
            ],
            [
                'name' => 'Sora',
                'link' => 'https://openai.com/sora',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Sora',
                'documentation_link' => 'https://openai.com/sora',
                'categories' => ['Generative AI', 'Image Generator'],
                'roles' => ['Designer', 'Product Manager', 'Software Engineer'],
                'tags' => ['video', 'openai', 'text-to-video', 'generative-ai', 'media'],
                'description' => 'AI инструмент от OpenAI за създаване на видеа от текстови описания. Генерира реалистични сцени и анимации.',
                'how_to_use' => 'Въведете текстово описание на желаната сцена. Sora ще генерира видеоклип до 60 секунди.',
                'real_examples' => "Пример: 'Котка скача през прозореца в залеза.'\nПример: 'Дрон кадрира плаж с вълни.'",
            ],
            [
                'name' => 'Perplexity',
                'link' => 'https://perplexity.ai',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Perplexity',
                'documentation_link' => 'https://docs.perplexity.ai',
                'categories' => ['Chatbot', 'Generative AI'],
                'roles' => ['Software Engineer', 'Product Manager', 'Data Scientist', 'QA'],
                'tags' => ['search', 'ai-assistant', 'research', 'citations', 'qa'],
                'description' => 'AI търсачка, която отговаря с източници. Идеална за изследвания и проверка на факти.',
                'how_to_use' => 'Въведете въпрос в полето за търсене. Perplexity ще отговори и ще приложи линкове към източниците.',
                'real_examples' => "Въпрос: 'Какви са последните промени в React 19?'\nВъпрос: 'Сравни Laravel vs Symfony за API.'",
            ],
            [
                'name' => 'ElevenLabs',
                'link' => 'https://elevenlabs.io',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=ElevenLabs',
                'documentation_link' => 'https://elevenlabs.io/docs',
                'categories' => ['Generative AI'],
                'roles' => ['Designer', 'Product Manager', 'Software Engineer'],
                'tags' => ['voice', 'tts', 'speech-synthesis', 'ai-voice', 'narration'],
                'description' => 'AI синтез на човешки глас от текст. Поддържа множество езици и стилове. Идеален за подкасти и аудио съдържание.',
                'how_to_use' => 'Регистрирайте се, изберете глас (или клонирайте свой), въведете текст и генерирайте аудио.',
                'real_examples' => "За подкаст: 'Прочети този скрипт с неутрален тон.'\nЗа реклама: 'Генерирай професионална озвучка за 30 сек.'",
            ],
            [
                'name' => 'Stable Diffusion',
                'link' => 'https://stability.ai/stable-diffusion',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Stable+Diffusion',
                'documentation_link' => 'https://github.com/Stability-AI/stablediffusion',
                'categories' => ['Image Generator', 'Generative AI'],
                'roles' => ['Designer', 'Software Engineer', 'Product Manager'],
                'tags' => ['image-generation', 'text-to-image', 'open-source', 'ai-art', 'prompts'],
                'description' => 'Отворен модел за генериране на изображения от текст. Може да работи локално или в облака.',
                'how_to_use' => 'Въведете prompt (описание на изображението) и натиснете Generate. Настройте параметри като стъпки и размер.',
                'real_examples' => "Prompt: 'Портрет на киборг, цифрово изкуство.'\nPrompt: 'Интерьер на модерна кухня, дневна светлина.'",
            ],
            [
                'name' => 'Runway Gen-2',
                'link' => 'https://runwayml.com',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Runway+Gen-2',
                'documentation_link' => 'https://docs.runwayml.com',
                'categories' => ['Generative AI', 'Image Generator'],
                'roles' => ['Designer', 'Product Manager', 'Software Engineer'],
                'tags' => ['video', 'text-to-video', 'ai-video', 'creative', 'gen-2'],
                'description' => 'Инструмент за AI генериране на видеа от текст или изображения. Gen-2 позволява създаване на кратки клипове.',
                'how_to_use' => 'Въведете текстов prompt или качете изображение. Runway ще генерира видеоклип. Редактирайте с вградените инструменти.',
                'real_examples' => "Prompt: 'Човек ходи по улица при дъжд.'\nImage-to-video: Заредете снимка и добавете движение.",
            ],
            [
                'name' => 'Adobe Firefly',
                'link' => 'https://www.adobe.com/products/firefly.html',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Adobe+Firefly',
                'documentation_link' => 'https://www.adobe.com/firefly/learn.html',
                'categories' => ['Image Generator', 'Generative AI'],
                'roles' => ['Designer', 'Product Manager'],
                'tags' => ['adobe', 'image-generation', 'creative', 'design', 'brand-safe'],
                'description' => 'Adobe AI за генериране на изображения и ефекти. Интегриран в Creative Cloud. Обучан на лицензирано съдържание.',
                'how_to_use' => 'Отворете Firefly в браузър или Photoshop/Illustrator. Въведете описание и генерирайте. Използвайте Generative Fill за ретуш.',
                'real_examples' => "Prompt: 'Закат над планина, маслени бои.'\nGenerative Fill: Изберете област и опишете какво да се добави.",
            ],
            [
                'name' => 'Suno AI',
                'link' => 'https://suno.ai',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Suno+AI',
                'documentation_link' => 'https://suno.ai',
                'categories' => ['Generative AI'],
                'roles' => ['Designer', 'Product Manager', 'Software Engineer'],
                'tags' => ['music', 'ai-music', 'song-generation', 'audio', 'creative'],
                'description' => 'AI за създаване на музика и песни от текстови описания. Генерира вокали, инструменти и аранжименти.',
                'how_to_use' => 'Опишете стила и темата на песента. Suno ще генерира инструментал и вокали. Можете да добавяте и текст на песента.',
                'real_examples' => "Описание: 'Летен поп сингъл за пътуване.'\nСтил: 'Акустична гитара, меланхоличен тон.'",
            ],
            [
                'name' => 'QuillBot',
                'link' => 'https://quillbot.com',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=QuillBot',
                'documentation_link' => 'https://quillbot.com/features',
                'categories' => ['Productivity', 'Generative AI'],
                'roles' => ['Software Engineer', 'Product Manager', 'Data Scientist', 'QA'],
                'tags' => ['paraphrase', 'grammar', 'writing', 'productivity', 'proofread'],
                'description' => 'Инструмент за префразиране, граматика и подобряване на текстове. Помага за ясно писане и избягване на плагиатство.',
                'how_to_use' => 'Поставете текст в полето и изберете режим (Paraphraser, Grammar Checker). Натиснете Summarize или Rewrite.',
                'real_examples' => "Префразиране: Поставете абзац и изберете синоними.\nОбобщение: Вмъкнете статия за кратко резюме.",
            ],
            [
                'name' => 'Leonardo.ai',
                'link' => 'https://leonardo.ai',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=Leonardo.ai',
                'documentation_link' => 'https://docs.leonardo.ai',
                'categories' => ['Image Generator', 'Generative AI'],
                'roles' => ['Designer', 'Software Engineer', 'Product Manager'],
                'tags' => ['image-generation', 'game-art', 'concept-art', 'ai-art', '3d'],
                'description' => 'AI платформа за генериране на изображения, особено за игри, концепт арт и 3D текстури. Много модели и стилове.',
                'how_to_use' => 'Изберете модел (Leonardo Diffusion, Anime, и др.), въведете prompt и генерирайте. Image-to-image за вариации.',
                'real_examples' => "Игров персонаж: 'Фантастичен воин, концепт арт, детайлен.'\nТекстура: 'Дървена повърхност за 3D модел.'",
            ],
            [
                'name' => 'HeyGen',
                'link' => 'https://www.heygen.com',
                'image' => 'https://placehold.co/600x400/6b21a8/ffffff?text=HeyGen',
                'documentation_link' => 'https://www.heygen.com/help',
                'categories' => ['Generative AI', 'Image Generator'],
                'roles' => ['Designer', 'Product Manager', 'Software Engineer'],
                'tags' => ['ai-avatar', 'video', 'talking-head', 'presentation', 'voice-clone'],
                'description' => 'AI видеогенератор с говорещи аватари. Клонирайте глас и създайте видеа с виртуални водещи от текст.',
                'how_to_use' => 'Създайте аватар (от снимка или шаблон), въведете скрипт и изберете глас. HeyGen генерира видео с говорещ аватар.',
                'real_examples' => "Презентация: 'Въведете текст и генерирайте онбординг видео.'\nАватар: 'Качете снимка за говорещ портрет.'",
            ],
        ];

        foreach ($tools as $data) {
            $categories = $data['categories'];
            $roles = $data['roles'];
            $tags = $data['tags'];
            unset($data['categories'], $data['roles'], $data['tags']);

            $tool = Tool::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['status' => 'approved'])
            );

            $categoryIds = Category::whereIn('name', $categories)->pluck('id')->toArray();
            $tool->categories()->sync(array_unique($categoryIds));

            $roleIds = Role::whereIn('name', $roles)->pluck('id')->toArray();
            $tool->roles()->sync(array_unique($roleIds));

            $tagIds = [];
            foreach ($tags as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $tool->tags()->sync(array_unique($tagIds));
        }
    }
}
