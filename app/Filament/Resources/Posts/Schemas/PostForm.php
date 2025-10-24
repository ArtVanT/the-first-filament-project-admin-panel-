<?php

namespace App\Filament\Resources\Posts\Schemas;

use Faker\Provider\Image;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                Flex::make([
                  Section::make('DatePicker')->components([
                    TextInput::make('title')->label('Title')->required(),
                    Textarea::make('content')->label('Content')->required(),
                    FileUpload::make('file')->label('File Upload')->disk('public'),
                    DateTimePicker::make('published_at')->label('Publish Date'),
                    
                  ]),
                  Section::make('Info list')->schema([
                    TextEntry::make('title'),
                    TextEntry::make('content'),
                    ImageEntry::make('file')->label('file')->disk('public'),
                  ])
                  ])
            ]);
    }
}
