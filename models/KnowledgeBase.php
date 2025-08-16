<?php

namespace app\models;
class KnowledgeBase
{
    /**
     * Структура тем и подтем
     * @var array<string, array<int, string>>
     */
    private array $data = [
        'Тема 1' => [
            '1.1',
            '1.2',
            '1.3',
        ],
        'Тема 2' => [
            '2.1',
            '2.2',
            '2.3',
        ],
    ];

    /**
     * Получить список всех тем
     * @return string[]
     */
    public function getThemes(): array
    {
        return array_keys($this->data);
    }

    /**
     * Получить список подтем для заданной темы
     * @param string $theme
     * @return string[]
     */
    public function getSubthemes(string $theme): array
    {
        return $this->data[$theme] ?? [];
    }

    /**
     * Получить содержимое для выбранной темы и подтемы
     * @param string $theme
     * @param string $subtheme
     * @return string
     */
    public function getContent(string $theme, string $subtheme): string
    {
        return "Некий текст, привязанный к Подтеме $subtheme";
    }
}
