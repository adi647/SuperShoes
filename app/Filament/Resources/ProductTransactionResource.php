<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductTransactionResource\Pages;
use App\Models\ProductTransaction;
use App\Models\PromoCode;
use App\Models\Shoe;
use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductTransactionResource extends Resource
{
    protected static ?string $model = ProductTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Transactions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    // STEP 1: Transaction Details
                    Forms\Components\Wizard\Step::make('Transaction Details')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\Select::make('shoe_id')
                                    ->label('Shoe')
                                    ->relationship('shoe', 'name')
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $shoe = Shoe::find($state);
                                        $price = $shoe ? $shoe->price : 0;

                                        $set('price', $price);

                                        $qty = $get('quantity') ?? 1;
                                        $subTotal = $price * $qty;
                                        $set('sub_total_amount', $subTotal);

                                        $discount = $get('discount_amount') ?? 0;
                                        $set('grand_total_amount', $subTotal - $discount);

                                        // Load dynamic sizes
                                        $sizes = $shoe ? $shoe->sizes()->pluck('size', 'id')->toArray() : [];
                                        $set('available_sizes', $sizes);
                                    })
                                    ->afterStateHydrated(function (callable $get, callable $set, $state) {
                                        if ($state) {
                                            $shoe = Shoe::find($state);
                                            $sizes = $shoe ? $shoe->sizes()->pluck('size', 'id')->toArray() : [];
                                            $set('available_sizes', $sizes);
                                        }
                                    }),

                                Forms\Components\Select::make('shoe_size')
                                    ->label('Shoe Size')
                                    ->options(fn (callable $get) => $get('available_sizes') ?? [])
                                    ->required()
                                    ->reactive(),

                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->default(1)
                                    ->required()
                                    ->prefix('Qty')
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $price = $get('price') ?? 0;
                                        $subTotal = $price * $state;

                                        $set('sub_total_amount', $subTotal);

                                        $discount = $get('discount_amount') ?? 0;
                                        $set('grand_total_amount', $subTotal - $discount);
                                    }),

                                Forms\Components\Select::make('promo_code_id')
                                    ->label('Promo Code')
                                    ->relationship('promoCode', 'code')
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $promo = PromoCode::find($state);
                                        $subTotal = $get('sub_total_amount') ?? 0;

                                        $discount = $promo ? $promo->discount_amount : 0;

                                        $set('discount_amount', $discount);
                                        $set('grand_total_amount', $subTotal - $discount);
                                    }),

                                Forms\Components\TextInput::make('sub_total_amount')
                                    ->label('Sub Total')
                                    ->readOnly()
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->required(),

                                Forms\Components\TextInput::make('discount_amount')
                                    ->label('Discount Amount')
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->required(),

                                Forms\Components\TextInput::make('grand_total_amount')
                                    ->label('Grand Total')
                                    ->readOnly()
                                    ->numeric()
                                    ->prefix('IDR')
                                    ->required(),

                                Forms\Components\Hidden::make('price'),
                            ]),
                        ]),

                    // STEP 2: Customer Information
                    Forms\Components\Wizard\Step::make('Customer Information')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\TextInput::make('name')->required(),
                                Forms\Components\TextInput::make('phone')->required(),
                                Forms\Components\TextInput::make('email')->required(),
                                Forms\Components\Textarea::make('address')->rows(3)->required(),
                                Forms\Components\TextInput::make('city')->required(),
                                Forms\Components\TextInput::make('post_code')->required(),
                            ]),
                        ]),

                    // STEP 3: Payment Information
                    Forms\Components\Wizard\Step::make('Payment Information')
                        ->schema([
                            Forms\Components\TextInput::make('booking_trx_id')
                                ->label('Booking TRX ID')
                                ->placeholder('Masukkan kode transaksi')
                                ->required(),

                            Forms\Components\Toggle::make('is_paid')
                                ->label('Sudah Membayar?')
                                ->inline(false),

                            Forms\Components\FileUpload::make('proof')
                                ->image()
                                ->directory('payment-proof')
                                ->required(),
                        ]),
                ])
                ->columns(1)
                ->skippable()
                ->columnSpan('full')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Thumbnail sepatu
                Tables\Columns\ImageColumn::make('shoe.thumbnail')
                    ->label('Shoe')
                    ->square()
                    ->size(50),

                // Customer Name
                Tables\Columns\TextColumn::make('name')->label('Customer'),

                // TRX ID
                Tables\Columns\TextColumn::make('booking_trx_id')->label('ID TRANSACTION'),

                // Paid Status
                Tables\Columns\IconColumn::make('is_paid')
                    ->label('Paid?')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
                SelectFilter::make('shoe_id')
                    ->label('Shoe')
                    ->relationship('shoe', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                // Approve Button
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (ProductTransaction $record) => !$record->is_paid)
                    ->action(function (ProductTransaction $record) {
                        $record->update(['is_paid' => true]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProductTransactions::route('/'),
            'create' => Pages\CreateProductTransaction::route('/create'),
            'edit'   => Pages\EditProductTransaction::route('/{record}/edit'),
        ];
    }
}
