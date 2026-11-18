<?php
namespace App\Enums;
enum Role: string
{
    case Admin = 'admin';
    case AssistantAdmin = 'assistant_admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) { self::Admin => 'Admin', self::AssistantAdmin => 'Assistant Admin', self::User => 'User' };
    }

    public function badgeClass(): string
    {
        return 'role-'.$this->value;
    }
}
