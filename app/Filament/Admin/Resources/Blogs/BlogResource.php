<?php

namespace App\Filament\Admin\Resources\Blogs;

use App\Filament\Admin\Resources\Blogs\Pages\CreateBlog;
use App\Filament\Admin\Resources\Blogs\Pages\EditBlog;
use App\Filament\Admin\Resources\Blogs\Pages\ListBlogs;
use App\Filament\Admin\Resources\Blogs\Schemas\BlogForm;
use App\Filament\Admin\Resources\Blogs\Tables\BlogsTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

use App\Models\Blog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;


class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;
    //setting navigation group
    protected static string|UnitEnum|null $navigationGroup = 'Blog Management';

    protected static ?string $navigationLabel = 'Blogs';
    
    //end setting navigation group
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'blog';

    public static function form(Schema $schema): Schema
    {
        return BlogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('title')
                ->limit(30)
                ->searchable(),

            ImageColumn::make('image')
                ->disk('public')
                ->square()
                ->size(50),

            TextColumn::make('tags.name')
                ->badge()
                ->limitList(2),

            TextColumn::make('user.name')
                ->label('Author'),

            TextColumn::make('category.name')
                ->label('Category'),

            TextColumn::make('status')
                ->badge(),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlogs::route('/'),
            'create' => CreateBlog::route('/create'),
            'edit' => EditBlog::route('/{record}/edit'),
        ];
    }
    
}
