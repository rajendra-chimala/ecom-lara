<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("General")
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('link')
                            ->url()
                            ->required(),

                    ]),

                Section::make("Icon")
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('icon')
                            ->label('Icon')
                            ->required(),
                    ]),
            ]);
    }
}
