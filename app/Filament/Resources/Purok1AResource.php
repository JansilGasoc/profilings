<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Purok1AResource\Pages;

use App\Models\Purok1A;


use Filament\Tables\Actions\Action as TablesActionsAction;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\Action;
use Filament\Forms\Form;
use Filament\Forms\Components\DatePicker;


use Filament\Forms\Get;


class Purok1AResource extends Resource
{
    protected static ?string $model = Purok1A::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Purok 1A';
    protected static ?int $navigationSort = 2;



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Select household head (Husband or Wife/Mother)
                Select::make('name_of_members')
                    ->label('(optional only) search and select relationship if a new member of family is child by their father or mother (Husband or Wife/Mother)')
                    ->searchable()
                    ->options(
                        \App\Models\Purok1::whereIn('relationship_to_head', ['husband', 'wife', 'mother'])
                            ->pluck('name_of_members', 'id')
                            ->toArray()
                    )
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $member = \App\Models\Purok1::find($state);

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
                                Purok1A::query()
                                    ->whereNotNull('house_hold_no')
                                    ->distinct()
                                    ->pluck('house_hold_no', 'house_hold_no')
                                    ->toArray()
                            )
                            ->afterStateUpdated(function ($state, callable $set) {
                                $existing = Purok1A::where('house_hold_no', $state)->first();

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
                TextColumn::make('house_hold_no')->sortable(),
                TextColumn::make('date_of_visit'),
                TextColumn::make('type_of_water_source'),
                TextColumn::make('type_of_facility'),
            ])
            ->defaultSort('house_hold_no')
            ->actions([
                Action::make('Add Member')
                    ->modalHeading('Add Member to Household')
                    ->form([
                        TextInput::make('name_of_members')->required(),
                        TextInput::make('relationship_to_head')->required(),
                        DatePicker::make('date_of_birth')->required(),
                        TextInput::make('age')->required(),
                        Select::make('sex')->options(['M' => 'Male', 'F' => 'Female'])->required(),
                        TextInput::make('civil_status')->required(),
                        TextInput::make('occupation')->required(),
                        TextInput::make('educational_attainment')->required(),
                    ])
                    ->action(function ($record, $data) {
                        Purok1A::create([
                            'purok1_a_id' => $record->id,
                            'name_of_members' => $data['name_of_members'],
                            'relationship_to_head' => $data['relationship_to_head'],
                            'date_of_birth' => $data['date_of_birth'],
                            'age' => $data['age'],
                            'sex' => $data['sex'],
                            'civil_status' => $data['civil_status'],
                            'occupation' => $data['occupation'],
                            'educational_attainment' => $data['educational_attainment'],
                        ]);
                    })
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurok1As::route('/'),
            'create' => Pages\CreatePurok1A::route('/create'),
            'edit' => Pages\EditPurok1A::route('/{record}/edit'),
        ];
    }
}
