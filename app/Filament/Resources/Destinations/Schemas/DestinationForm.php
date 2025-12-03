<?php

namespace App\Filament\Resources\Destinations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DestinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Destinasi')
                    ->required(),

                TextInput::make('location')
                    ->label('Lokasi')
                    ->required(),

                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->default(null)
                    ->columnSpanFull(),

                FileUpload::make('image')
                    ->label('Cover Utama')
                    ->image()
                    ->required()
                    ->disk('public_uploads')
                    ->directory('destinations'),

                RichEditor::make('ticket_price')
                    ->label('Harga Tiket')
                    ->placeholder('Rp 50.000 / Rp 350.000'),

                TextInput::make('opening_hours')
                    ->label('Jam Buka')
                    ->placeholder('Setiap Hari, 06:00 - 17:00 WIB'),
                
                RichEditor::make('facilities')
                    ->label('Fasilitas')
                    ->placeholder('Area Parkir, Mushola, Pemandu Wisata'),
                
                TextInput::make('whatsapp')
                    ->label('Nomor WhatsApp')
                    ->placeholder('628202012012')
                    ->maxLength(20),

                TextInput::make('map')
                    ->label('Gmaps Url')
                    ->placeholder(''),

                Repeater::make('gallery')
                    ->label('Galeri')
                    ->schema([
                        FileUpload::make('url')
                            ->image()
                            ->disk('public_uploads')
                            ->directory('gallery')
                            ->label('Foto')
                            ->visibility('public')
                    ])
                    ->default([])
                    ->maxItems(5)
                    ->columns(1)
            ]);
    }
}
