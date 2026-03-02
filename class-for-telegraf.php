<?php

    abstract class Storage
    {
        public $fileName;
        abstract function create(TelegrafText $file);
        abstract function read(string $slug);
        abstract function update(string $slug, string $text);
        abstract function delete(string $slug);
        abstract function list();
    }
    abstract class User
    {
        public $id;
        public $name;
        public $role;
        abstract function getTextToEdit(int $id, string $role);
    }
    class FileStorage extends Storage
    {
        const FILE_TYPE = '.txt';
        function generateUniqueFileName(string $baseName):string
        {
            $fileName = $baseName . self::FILE_TYPE;
            $counter = 1;
            while (file_exists($fileName))
            {
                $fileName = $baseName . '_' . $counter . self::FILE_TYPE;
                $counter++;
            }
            return $fileName;
        }
        function create(TelegrafText $file)
        {
            $data = [
                'title'=> $file->title,
                'text'=> $file->text,
                'author'=> $file->author,
                'published'=> $file->published
            ];
            $baseName = $file->slug . '_' . date('Y-m-d');
            $fileName = $this->generateUniqueFileName($baseName);
            $file ->slug = $fileName;
            $serializedData = serialize($data);
            file_put_contents($file->slug, $serializedData);
            return $file->slug;
        }
        function read(string $slug): ?TelegrafText
        {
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
            $text = new TelegrafText(
                $data['title'],
                $data['text'],
                $data['author']
            );
            $text->published = $data['published'];
            $text->slug = $slug;
            return $text;
        }
        function update(string $slug, string $text)
        {
            $file = $this-> read($slug);
            $file->text = $text;
            $data = [
                'title'=> $file->title,
                'text'=> $file->text,
                'author'=> $file->author,
                'published'=> $file->published
            ];
            $serializedData = serialize($data);
            file_put_contents($file->slug, $serializedData);
            return $file->slug;
        }
        function delete(string $slug)
        {
            if (!file_exists($slug))
            {
                echo 'Такого файла не существует!';
                return;
            }
            unlink($slug);
        }
        function list()
        {
            $listText = [];
            $searchRoot = 'texts';
            $listElements = scandir($searchRoot);
            for ($i = 0; $i < count($listElements); $i++)
            {
                if ($listElements[$i] == '.' || $listElements[$i] == '..')
                {
                    continue;
                }
                $data = unserialize(file_get_contents($searchRoot . '/' . $listElements[$i]));
                $text = new TelegrafText(
                    $data['title'],
                    $data['text'],
                    $data['author']
                );
                $text->published = $data['published'];
                $text->slug = $listElements[$i];
                $listText[] = $text;
            }
        if (count($listText) == 0)
        {
            echo 'Ошибка чтения!, не обнаружено ни одного текста!';
            return [];
        }
        return $listText;
        }
    }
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
        function editText(string $title, string $text)
        {
            $this->title = $title;
            $this->text = $text;
            $this->slug = str_replace(' ', '-', $title) . self::FILE_TYPE;
        }
    }
