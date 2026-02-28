<?php

    class TelegrafText
    {
        public $title;
        public $text;
        public $author;
        public $published;
        public $slug;
        const FILE_TYPE = '.txt';
        function __construct(string $title, string $text, string $author)
        {
            $this->title = $title;
            $this->text = $text;
            $this->author = $author;
            $this->published = date('Y-m-d H:i');
            $this->slug = str_replace(' ', '-', $title).self::FILE_TYPE;
        }
        function storeText()
        {
            $data = [
                'title'=> $this->title,
                'text'=> $this->text,
                'author'=> $this->author,
                'published'=> $this->published
            ];
            $serializedData = serialize($data);
            file_put_contents($this->slug, $serializedData);
            echo $this->slug . PHP_EOL;
            return $this->slug;
        }
        public static function loadText(string $slug)
        {;
            if (!file_exists($slug))
            {
                echo 'Такого файла не существует!';
                return null;
            }
            if (filesize($slug) == 0)
            {
                return null;
            }

            $data = unserialize(file_get_contents($slug));
            $TelegrafText = new self(
                $data['title'],
                $data['text'],
                $data['author']
            );
            $TelegrafText->published = $data['published'];
            $TelegrafText->slug = $slug;
            return $TelegrafText;
        }
        function editText(string $title, string $text)
        {
            $this->title = $title;
            $this->text = $text;
            $this->slug = str_replace(' ', '-', $title) . self::FILE_TYPE;
        }
    }
    $other = new TelegrafText('Essay',
        'Любовь — это тихий свет в душе, который не гаснет даже в самые тёмные времена. Это не просто чувство, а выбор быть рядом, несмотря ни на что. Она живёт в заботе, понимании и тихом счастье простых мгновений.',
        'Dmitriy Golosov');
    $other -> editText('Work',
        'Любовь — это тихий свет в душе, который не гаснет даже в самые тёмные времена. Это не просто чувство, а выбор быть рядом, несмотря ни на что.'
        );
    $other -> storeText();
    $loadedText = TelegrafText::loadText('Essay.txt');
    echo $loadedText->title . PHP_EOL;
    $loadedText -> editText(
        'poem',
        'За окном шумит листва,
            Шепчет нежные слова.
            Ветер гонит облака,
            Жизнь легка и широка.
            
            Тихий вечер настаёт,
            Звёзды водят хоровод.
            В этом мире всё не зря —
            Жизнь, как утра свет, горя.');
    $loadedText->storeText();
    $loadedText2 = TelegrafText::loadText('poem.txt');
    echo $loadedText2->title;