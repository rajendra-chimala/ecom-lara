<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyForm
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
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required(),
                        TextInput::make('phone')
                            ->tel()
                            ->required(),
                        TextInput::make('address')
                            ->required(),
                        FileUpload::make('logo')
                            ->required(),
                    ]),
                Section::make("links")
                    ->columns(1)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('play_store_link')
                            ->label('Play Store Link')
                            ->url()
                            ->default(null),
                        TextInput::make('iso_link')
                            ->label('ISO Link')
                            ->url()
                            ->default(null),
                    ]),
                RichEditor::make('policy')
                    ->default(null)
                    ->extraInputAttributes(['style' => 'min-height: 200px;'])
                    ->columnSpanFull(),
                RichEditor::make('how_to_order')
                    ->default(null)
                    ->extraInputAttributes(['style' => 'min-height: 200px;'])
                    ->columnSpanFull(),
                RichEditor::make('terms')
                    ->default(null)
                    ->extraInputAttributes(['style' => 'min-height: 200px;'])
                    ->columnSpanFull(),
            ]);
    }
}
