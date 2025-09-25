<?php
namespace App\Enum;

enum TaskPriorityEnum: int
{
    case LOW = 0;
    case MEDIUM = 1;
    case HIGH = 2;

    public function label(): string
    {
        return match($this) {
            self::LOW => 'Low',
            self::MEDIUM => 'Medium',
            self::HIGH => 'High',
        };
    }

    public static function fromLabel(string $label): ?self
    {
        return match(strtolower($label)) {
            'low' => self::LOW,
            'medium' => self::MEDIUM,
            'high' => self::HIGH,
            default => null,
        };
    }

    public static function all(): array
    {
        return [
            self::LOW,
            self::MEDIUM,
            self::HIGH,
        ];
    }

    
}