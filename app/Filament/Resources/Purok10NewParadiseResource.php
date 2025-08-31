<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Purok10NewParadiseResource\Pages;
use App\Filament\Resources\Purok10NewParadiseResource\RelationManagers;
use App\Models\Purok10NewParadise;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Collection;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class Purok10NewParadiseResource extends Resource
{
    protected static ?string $model = Purok10NewParadise::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Purok-10 New Paradise';
    protected static ?int $navigationSort = 12;
    public static function form(Form $form): Form
    {
        return $form

            // header for the form
            ->schema([
                // Select household head (Husband or Wife/Mother)
                Select::make('name_of_members')
                    ->label('(optional only) search and select relationship if a new member of family is child by their father or mother (Husband or Wife/Mother)')
                    ->searchable()
                    ->options(
                        \App\Models\Purok10NewParadise::whereIn('relationship_to_head', ['husband', 'wife', 'mother'])
                            ->pluck('name_of_members', 'id')
                            ->toArray()
                    )
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $member = \App\Models\Purok10NewParadise::find($state);

                        if ($member) {
                            $household = \App\Models\Purok1::where('house_hold_no', $member->house_hold_no)->first();

                            if ($household) {
                                $set('house_hold_no', $household->house_hold_no);
                                $set('date_of_visit', $household->date_of_visit);
                                $set('type_of_water_source', $household->type_of_water_source);
                                $set('type_of_facility', $household->type_of_facility);
                                $set('back_yard_garden', $household->back_yard_garden);
                                $set('mrf', $household->mrf);
                            }
                        }
                    }),


                Section::make('Household Info')
                    ->schema([

                        Select::make('house_hold_no')
                            ->label('Household No')
                            ->searchable()
                            ->reactive()
                            ->options(
                                Purok10NewParadise::query()
                                    ->whereNotNull('house_hold_no')
                                    ->distinct()
                                    ->pluck('house_hold_no', 'house_hold_no')
                                    ->toArray()
                            )
                            ->afterStateUpdated(function ($state, callable $set) {
                                $existing = Purok10NewParadise::where('house_hold_no', $state)->first();

                                if ($existing) {
                                    $set('date_of_visit', $existing->date_of_visit);
                                    $set('type_of_water_source', $existing->type_of_water_source);
                                    $set('type_of_facility', $existing->type_of_facility);
                                    $set('back_yard_garden', $existing->back_yard_garden);
                                    $set('mrf', $existing->mrf);
                                }
                            })
                            ->required(),

                        // Button to trigger the modal for adding a new household number
                        TextInput::make('house_hold_no')
                            ->label('Add New Household No')
                            ->placeholder('Enter new household number')
                            ->nullable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $set('house_hold_no', $state); // Set the new `house_hold_no`
                                }
                            })->required(),

                        // TextInput for New Household No, hidden initially
                        TextInput::make('house_hold_no')
                            ->label('New Household No')
                            ->nullable()
                            ->hidden(fn($get) => $get('house_hold_no') !== null) // Hide if `house_hold_no` is already selected
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $set('house_hold_no', $state); // Set the new `house_hold_no`
                                }
                            })
                            ->required(),

                        // Modal to add new Household No
                        // Removed invalid Modal component
                        DatePicker::make('date_of_visit')->label('Date of Visit')->nullable()->required(),
                        TextInput::make('type_of_water_source')->label('Type of Water Source')->nullable()->helperText('e.g. level1, level2')->required(),
                        TextInput::make('type_of_facility')->label('Type of Facility')->nullable()->helperText('e.g. water sealed, open pit')->required(),
                        Select::make('back_yard_garden')
                            ->options(['yes' => 'Yes', 'no' => 'No'])
                            ->nullable(),
                        Select::make('mrf')
                            ->options(['y' => 'Yes', 'n' => 'No'])
                            ->nullable(),
                    ])->columns(2),


                // table for the member information
                Section::make('Member Information')
                    ->schema([
                        TextInput::make('name_of_members')->label('Name of Members')->nullable(),
                        Select::make('relationship_to_head')
                            ->label('Relationship to Head')
                            ->options([
                                'husband' => 'Husband',
                                'wife' => 'Wife',
                                'child' => 'Child',
                                'other' => 'Other'
                            ])

                            ->nullable()
                            ->required(),

                        DatePicker::make('date_of_birth')->label('Date of Birth')->nullable()->required(),
                        TextInput::make('age')->label('Age')->nullable()->required(),
                        Select::make('sex')
                            ->options(['male' => 'Male', 'female' => 'Female'])
                            ->nullable()->required(),
                        Select::make('civil_status')
                            ->options([
                                'single' => 'Single',
                                'married' => 'Married',
                                'widowed' => 'Widowed',
                                'divorced' => 'Divorced'
                            ])
                            ->nullable()
                            ->required(),
                        TextInput::make('occupation')->nullable()->required(),
                        TextInput::make('educational_attainment')->label('Educational Attainment')->nullable()->required(),
                        TextInput::make('ethnicity')->nullable()->required(),
                        TextInput::make('religion')->nullable()->required(),
                        Select::make('f4ps')
                            ->label('4Ps Member')
                            ->options(['yes' => 'Yes', 'no' => 'No'])
                            ->nullable()
                            ->required(),
                        TextInput::make('fps_no')->label('4Ps no.')->nullable()->required(),
                        TextInput::make('f4ps_no')->nullable()->required(),
                        TextInput::make('philhealth_category')->nullable()->required(),
                        TextInput::make('philhealth_no')->nullable()->required(),
                        Textarea::make('medical_history')->nullable()->required(),
                        TextInput::make('family_planning_method_used')->nullable()->required(),
                        DatePicker::make('f_p_status_date_started')->label('Family Planning Start Date')->nullable(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('house_hold_no')->label('Household No')->searchable(),
                Tables\Columns\TextColumn::make('date_of_visit')->label('Date of Visit'),
                Tables\Columns\TextColumn::make('type_of_water_source')->label('Type of Water Source'),
                Tables\Columns\TextColumn::make('type_of_facility')->label('Type of Facility'),
                Tables\Columns\TextColumn::make('back_yard_garden')->label('Back Yard Garden'),
                Tables\Columns\TextColumn::make('mrf')->label('MRF'),
                Tables\Columns\TextColumn::make('name_of_members')->label('Name of Members'),
                Tables\Columns\TextColumn::make('relationship_to_head')->label('Relationship to Head'),
                Tables\Columns\TextColumn::make('date_of_birth')->label('Date of Birth'),
                Tables\Columns\TextColumn::make('age')->label('Age'),
                Tables\Columns\TextColumn::make('sex')->label('Sex')->searchable(),
                Tables\Columns\TextColumn::make('civil_status')->label('Civil Status')->searchable(),
                Tables\Columns\TextColumn::make('occupation')->label('Occupation'),
                Tables\Columns\TextColumn::make('educational_attainment')->label('Educational Attainment'),
                Tables\Columns\TextColumn::make('ethnicity')->label('Ethnicity'),
                Tables\Columns\TextColumn::make('religion')->label('Religion')->searchable(),
                Tables\Columns\TextColumn::make('f4ps')->label('4Ps'),
                Tables\Columns\TextColumn::make('f4ps_no')->label('4Ps no')->searchable(),
                Tables\Columns\TextColumn::make('philhealth_category')->label('PhilHealth Category'),
                Tables\Columns\TextColumn::make('philhealth_no')->label('PhilHealth No')->searchable(),
                Tables\Columns\TextColumn::make('medical_history')->label('Medical History'),
                Tables\Columns\TextColumn::make('family_planning_method_used')->label('Family Planning Method Used'),
                Tables\Columns\TextColumn::make('f_p_status_date_started')->label('Family Planning Status Date Started'),
            ])
            ->filters([
                Filter::make('Search by Member Name')
                    ->form([
                        TextInput::make('name')->label('Member Name'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['name'])) {
                            return $query;
                        }

                        $matchedHouseholds = Purok10NewParadise::where('name_of_members', 'like', '%' . $data['name'] . '%')
                            ->pluck('house_hold_no');

                        if ($matchedHouseholds->isNotEmpty()) {
                            return $query->whereIn('house_hold_no', $matchedHouseholds);
                        }

                        return $query->whereRaw('0 = 1');
                    }),


                Filter::make('Search by Age')
                    ->form([
                        TextInput::make('age')->label('Age'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['age'])) {
                            return $query;
                        }

                        return $query->where('age', $data['age']);
                    }),

                Filter::make('Search by Household No')
                    ->form([
                        TextInput::make('house_hold_no')->label('Household No'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['house_hold_no'])) {
                            return $query;
                        }

                        return $query->where('house_hold_no', $data['house_hold_no']);
                    }),



                Filter::make('4ps')
                    ->form([
                        Select::make('4ps')
                            ->options([
                                'yes' => 'Yes',
                                'no' => 'No',
                            ])
                            ->label('4Ps'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['4ps'])) {
                            return $query;
                        }

                        return $query->where('4ps', $data['4ps']);
                    }),
            ])
            ->searchable()
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    // Bulk Delete Action
                    DeleteBulkAction::make(),

                    // Bulk Print Selected Action
                    BulkAction::make('print_selected')
                        ->label('Print Selected')
                        ->icon('heroicon-o-printer')
                        ->action(function (Collection $records) {
                            // The $records are an Eloquent Collection, so we can handle them directly
                            $recordIds = $records->pluck('id')->toArray();

                            // Pass the IDs to a route where you can handle the bulk printing
                            return redirect()->route('purok1.print_bulk', ['ids' => implode(',', $recordIds)]);
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurok10NewParadises::route('/'),
            'create' => Pages\CreatePurok10NewParadise::route('/create'),
            'edit' => Pages\EditPurok10NewParadise::route('/{record}/edit'),
        ];
    }
}
