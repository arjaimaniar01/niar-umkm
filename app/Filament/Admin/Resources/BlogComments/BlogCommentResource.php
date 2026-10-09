<?php

namespace App\Filament\Admin\Resources\BlogComments;

use App\Filament\Admin\Resources\BlogComments\Pages\CreateBlogComment;
use App\Filament\Admin\Resources\BlogComments\Pages\EditBlogComment;
use App\Filament\Admin\Resources\BlogComments\Pages\ListBlogComments;
use App\Filament\Admin\Resources\BlogComments\Schemas\BlogCommentForm;
use App\Filament\Admin\Resources\BlogComments\Tables\BlogCommentsTable;
use App\Models\BlogComment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BlogCommentResource extends Resource
{
    protected static ?string $model = BlogComment::class;

    //setting navigation group
    protected static string|UnitEnum|null $navigationGroup = 'Blog Management';
    protected static ?string $navigationLabel = 'Comments';
    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BlogCommentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlogCommentsTable::configure($table);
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
            'index' => ListBlogComments::route('/'),
            'create' => CreateBlogComment::route('/create'),
            'edit' => EditBlogComment::route('/{record}/edit'),
        ];
    }
}
