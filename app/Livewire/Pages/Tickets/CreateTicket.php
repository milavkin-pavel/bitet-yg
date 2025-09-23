<?php

namespace App\Livewire\Pages\Tickets;

use App\Mail\TicketCreated;
use App\Models\Settings;
use App\Models\Ticket;
use App\Models\TicketPassenger;
use App\Models\User;
use App\Models\UserEvent;
use App\Services\TicketBooking\TicketBookingServiceFactory;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CreateTicket extends Component
{
    #[Locked]
    public $trip;

    public $from;
    public $to;

    #[Locked]
    public $providerId;

    #[Locked]
    public $extra_charge_multofactor;
    
    public $totalTicketPrice;
    public $passengers = [];

    public $email;
    public $password;
    public $phone = "+7 ";

    /**
     * @return array<string,string>
     */
    protected function rules(): array
    {

        $defaultRules = [
            'phone' => 'required|size:18',
            'passengers.*.family' => 'required|min:3',
            'passengers.*.name' => 'required|min:3',
            'passengers.*.otchestvo' => 'required|min:3',
            'passengers.*.numberBaggage' => 'integer|max:2',
            'passengers.*.birthday' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
                'after_or_equal:150 years ago',
            ],
            'passengers.*.numberDocument' => [
                'required',
                'min:3',
                function ($attribute, $value, $fail) {
                    $index = explode('.', $attribute)[1];
                    
                    // Проверяем, что тип документа установлен
                    if (!isset($this->passengers[$index]['typeDocument'])) {
                        $fail('Тип документа не указан');
                        return;
                    }
                    
                    $typeDocument = $this->passengers[$index]['typeDocument'];
                    
                    switch ($typeDocument) {
                        case '1': // Паспорт РФ
                            if (!preg_match('/^\d{4}[-\s]?\d{6}$/', $value)) {
                                $fail('Неверный формат паспорта РФ. Должен быть в формате: XXXX-XXXXXX или XXXX XXXXXX');
                            }
                            break;
                        
                        case '2': // Загранпаспорт
                            if (!preg_match('/^\d{2}\s?\d{7}$/', $value)) {
                                $fail('Неверный формат загранпаспорта. Должен быть в формате: XX XXXXXXX или XXXXXXXX');
                            }
                            break;
                        
                        case '5': // Свидетельство о рождении
                            if (!preg_match('/^[A-Z]{2}-?[А-Я]{2}\s?\d{6}$/', $value)) {
                                $fail('Неверный формат свидетельства о рождении. Должен быть в формате: АА-БВ 123456 или ААБВ123456');
                            }
                            break;
                        
                        case '9': // Военный билет
                            if (!preg_match('/^[А-Я]{2}\s?\d{7}$/', $value)) {
                                $fail('Неверный формат военного билета. Должен быть в формате: АА 1234567 или АА1234567');
                            }
                            break;
                    }
                },
            ],

        ];

        if(Auth::check()){
            return $defaultRules;
        }

        return array_merge(
            [
                'email' => 'required|email',
                'password' => 'required|min:3',
            ], 
            $defaultRules
        );
    }

    /**
     * @return array<string,string>
     */
    protected function messages(): array
    {
        return [
            'email' => 'Неверная почта',
            'password' => 'Неверный пароль',
            'phone' => 'Неверный телефон',
            'passengers.*.family' => 'Введите фамилию',
            'passengers.*.name' => 'Введите имя',
            'passengers.*.otchestvo' => 'Введите отчество',
            'passengers.*.numberBaggage' => 'Неверное кол-во багажа',
            'passengers.*.birthday' => 'Введите дату рождения верно',
            'passengers.*.birthday.date_format' => 'Неверный формат даты рождения (требуется ГГГГ-ММ-ДД)',
            'passengers.*.birthday.before_or_equal' => 'Дата рождения не может быть в будущем',
            'passengers.*.birthday.after_or_equal' => 'Возраст не может превышать 150 лет',
            'passengers.*.numberDocument' => 'Введите верный номер документа',
        ];
    }

    public function getFreeSeat(): bool|int
    {
        $mapSeats = $this->trip['mapSeats'];
        shuffle($mapSeats);

        $occupiedSeats = Arr::pluck($this->passengers, 'numberSeat');

        $freeSeat = Arr::first($mapSeats, function($seat, $key) use ($occupiedSeats){
            return !in_array($seat['numberSeat'], $occupiedSeats);
        });

        if (empty($freeSeat)) {
            return false;
        }
        
        return (int) $freeSeat['numberSeat'];
    }


    /**
     * @return array<string,string>
     * @param bool $isNew
     */
    private function getNewPassangerData( bool $isNew = false ): array
    {
        // getting freedom numberSeat

        $numberSeat = $this->getFreeSeat();

        if (empty($numberSeat)) {
            return [];
        }

        $family = $name = $otchestvo = "";
        if (!$isNew && Auth::check()) {
            $nameArr = explode(' ', Auth::user()->name, 3);
            if (count($nameArr) == 3) {
                [$family, $name, $otchestvo] = $nameArr;
            }
        }

        return [
            "family" => $family,
            "name" => $name,
            "otchestvo" => $otchestvo,
            "gender" =>"М",
            "type" =>"ПОЛНЫЙ",
            "birthday" =>"", // 2000-06-08
            "idCitizen" =>"РОССИЯ",
            "numberBaggage" =>"0",
            "typeDocument" =>"1",
            "numberDocument" =>"", // 1236-456321
            "numberSeat" => $numberSeat,
            "price" =>"0",
            "priceBaggage" =>"0",
            "priceServiceCharge" =>"0",
            "telefon" =>"", // 89285555555
            // "consent" =>1,
        ];
    }

    private function calculateTotalPrice(): void
    {
        $this->totalTicketPrice = 0;
        foreach ($this->passengers as $k => $passenger) {
            $this->totalTicketPrice += $this->getPriceForPassenger($this->passengers[$k]);
        }
    }

    /**
     * @param mixed $passenger
     */
    private function getPriceForPassenger(&$passenger): int
    {
        $totalPrice = 0;

        if ($passenger['type'] == "ДЕТСКИЙ") {
            $passenger['price'] = (float) $this->trip['priceChild'];
        }else{
            $passenger['price'] = (float) $this->trip['price'];
        }

        $totalPrice += $passenger['price'];

        if (!empty($this->trip['priceServiceCharge'])) {
            $passenger['priceServiceCharge'] = (float) $this->trip['priceServiceCharge'];
        }else{
            $passenger['priceServiceCharge'] = 0;
        }

        if (is_numeric($passenger['numberBaggage'])) {
            $totalPrice += $passenger['numberBaggage'] * $this->trip['priceBaggage'];
            // $passenger['price'] += $passenger['numberBaggage'] * $this->trip['priceBaggage'];
            $passenger['priceBaggage'] = $this->trip['priceBaggage'];
        }

        $totalPrice += $passenger['priceServiceCharge'];

        return $totalPrice;
    }

    public function updatedPassengers(): void{
        $this->calculateTotalPrice();
    }

    public function addPassenger(): void
    {
        if (count($this->passengers) >= 3) {
            return;
        }

        $passenger = $this->getNewPassangerData(true);

        if(!$passenger){
            return;
        }

        $this->passengers[] = $passenger;
        $this->calculateTotalPrice();
    }

    public function removePassenger(): void
    {
        if (count($this->passengers) <= 1) {
            return;
        }

        array_pop($this->passengers);
        $this->calculateTotalPrice();
    }

    private function getUser(): ?Authenticatable
    {
        return Auth::user();
    }

    private function authUser(): bool
    {

        $passanger = current($this->passengers);

        if(Auth::check()){
            $user = User::query()->findOrFail(Auth::id());
        }else{

            $user = User::query()->where('email', '=', $this->email)->first();

            if ($user === null) {
                $user = User::query()->create([
                    'name' => "{$passanger['family']} {$passanger['name']} {$passanger['otchestvo']}",
                    'email' => $this->email,
                    'password' => Hash::make($this->password),
                    "phone" => $this->phone,
                ]);
            }

            $b = Auth::attempt([
                'email' => $this->email,
                'password' => $this->password,
            ]);

            if(!$b){
                return false;
            }

            request()->session()->regenerate();
        }

        $user->phone = $this->phone;
        $user->name = "{$passanger['family']} {$passanger['name']} {$passanger['otchestvo']}";
        $user->save();

        return true;
    }

    private function findStationKeyByCode($code) {
        $busStations = config('app.bus_stations');
        foreach ($busStations as $key => $station) {
            if ($station['code'] === $code) {
                return $key;
            }
        }
        return false;
    }


    public function pay(TicketBookingServiceFactory $bookingFactory): void{
        $this->validate();
        
        if( !$this->authUser() ){
            $this->addError('auth-error', 'Ошибка авторизации');
            return;
        }

        // Создаем событие начала бронирования
        UserEvent::create([
            'user_id' => Auth::id(),
            'event_type' => 'book_ticket',
            'event_data' => [
                'status' => 'started',
                'trip_id' => $this->trip['idTrip'] ?? 0,
                'from_location' => session('trip-from-selected'),
                'to_location' => session('trip-to-selected'),
                'depart_date' => $this->trip['departDate'] ?? '',
                'depart_time' => $this->trip['departTime'] ?? '',
                'passengers_count' => count($this->passengers),
                'total_price' => $this->totalTicketPrice,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $bookingService = $bookingFactory->create(session('booking-service-provider-id'));

        $this->calculateTotalPrice();

        $settings = Settings::query()->first();

        $idDepartPlace = session('idDepartPlace');
        $idArrivePlace = session('idArrivePlace');

        $listSeats = [];
        foreach ($this->passengers as $passenger) {

            // if (!empty($this->trip['transit'])) {
            //     $listSeats[] = ['numberSeat' => 'б/м'];
            // }else{
            //     $listSeats[] = ['numberSeat' => $passenger['numberSeat']];
            // }

            $listSeats[] = ['numberSeat' => $passenger['numberSeat']];
            
        }

        $fromLocations = $bookingService->from();
        $fromLocation = Arr::first($fromLocations, function ($value) use($idDepartPlace){
            return $value['id'] == $idDepartPlace;
        });

        $toLocations = $bookingService->to($idDepartPlace);
        $toLocation = Arr::first($toLocations, function ($value) use($idArrivePlace){
            return $value['id'] == $idArrivePlace;
        });

        $created_at = now();

        try {

            $bookingResponse = $bookingService->bookTicket([
                "idTrip" => $this->trip['idTrip'] ?? 0, 
                "id_from_point" => $this->trip['id_from_point'] ?? 0,
                "id_to_point" => $this->trip['id_to_point'] ?? 0,
                "created_at" => $created_at,
                "uidVedomost" => $this->trip['uidVedomost'],
                "departTime" => $this->trip['departTime'],
                "fromId" => $idDepartPlace,
                "toId" => $idArrivePlace,
                "seats" => $listSeats,
                "total_price" => $this->totalTicketPrice,
                "phone" => $this->getPhoneOnlyNumbers(),
                "passengers" => $this->passengers,
            ]);
            
        } catch (\App\Services\BiletAPI\BiletAPIException $e) {
            // Создаем событие неудачного бронирования
            UserEvent::create([
                'user_id' => Auth::id(),
                'event_type' => 'book_ticket',
                'event_data' => [
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'trip_id' => $this->trip['idTrip'] ?? 0,
                    'from_location' => session('trip-from-selected'),
                    'to_location' => session('trip-to-selected'),
                    'depart_date' => $this->trip['departDate'] ?? '',
                    'depart_time' => $this->trip['departTime'] ?? '',
                    'passengers_count' => count($this->passengers),
                    'total_price' => $this->totalTicketPrice,
                ],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $this->addError('err', $e->getMessage());
            return;
        }

        $bookingResponse = current($bookingResponse);
        $bus_station_id = $this->findStationKeyByCode(session('booking-service-provider-id'));

        $ticket = Ticket::query()->create([
            "created_at" => $created_at,
            "user_id" => $this->getUser()->id,
            "idVedomost" => $this->trip['idVedomost'],
            "uidVedomost" => $this->trip['uidVedomost'],
            "idArrivePlace" => $idArrivePlace,
            "idDepartPlace" => $idDepartPlace,
            "listSeats" => json_encode($listSeats),
            "idReservation" => $bookingResponse['idReservation'],
            "uidReservation" => $bookingResponse['uidReservation'],
            "status" => "Создан",
            "departDate" => $this->trip['departDate'],
            "departTime" => $this->trip['departTime'],
            "arriveDate" => $this->trip['arriveDate'],
            "arriveTime" => $this->trip['arriveTime'],
            "nameRoute" => $this->trip['nameRoute'],
            "markaBus" => $this->trip['markaBus'],
            "price" => $this->totalTicketPrice,
            "travelTime" => $this->trip['travelTime'],
            "idRoute" => $this->trip['idRoute'],
            "departName" => $fromLocation['name'],
            "departAddress" => $fromLocation['address'],
            "arrivalName" => $toLocation['name'],
            "arrivalAddress" => $toLocation['address'],
            "extra_charge_ticket" => $settings->extra_charge_ticket,
            "bus_station_id" => $bus_station_id,
        ]);

        // Создаем событие успешного бронирования
        UserEvent::create([
            'user_id' => Auth::id(),
            'event_type' => 'book_ticket',
            'event_data' => [
                'status' => 'success',
                'ticket_id' => $ticket->id,
                'trip_id' => $this->trip['idTrip'] ?? 0,
                'from_location' => session('trip-from-selected'),
                'to_location' => session('trip-to-selected'),
                'depart_name' => $fromLocation['name'],
                'arrival_name' => $toLocation['name'],
                'depart_date' => $this->trip['departDate'] ?? '',
                'depart_time' => $this->trip['departTime'] ?? '',
                'passengers_count' => count($this->passengers),
                'total_price' => $this->totalTicketPrice,
                'reservation_id' => $bookingResponse['idReservation'] ?? '',
                'reservation_uid' => $bookingResponse['uidReservation'] ?? '',
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        foreach ($this->passengers as $passenger) {
            
            TicketPassenger::query()->create([
                "ticket_id" => $ticket->id,
                "family" => $passenger['family'],
                "name" => $passenger['name'],
                "otchestvo" => $passenger['otchestvo'],
                "gender" => $passenger['gender'],
                "type" => $passenger['type'],
                "birthday" => $passenger['birthday'],
                "idCitizen" => $passenger['idCitizen'],
                "typeDocument" => $passenger['typeDocument'],
                "numberDocument" => $passenger['numberDocument'],
                "numberSeat" =>  $passenger['numberSeat'],
                "numberBaggage" =>  $passenger['numberBaggage'],
                "price" => $passenger['price'],
                "priceBaggage" => $passenger['priceBaggage'],
                "priceServiceCharge" => $passenger['priceServiceCharge'],
                "telefon" => $this->getPhoneOnlyNumbers(),
                "status" => "Создан",
                "uidTicket" => "Пусто",
                "numberTicket" => "Пусто",
                "listBaggage" => [],
            ]);

        }
        
        $yooClient = new \YooKassa\Client();
        $yooClient->setAuth($settings->yk_shop_id, $settings->yk_secret_key);

        try {
            $idempotenceKey = uniqid('', true);
            $response = $yooClient->createPayment(
                array(
                    'amount' => array(
                        'value' => $this->totalTicketPrice * $this->extra_charge_multofactor,
                        'currency' => 'RUB',
                    ),
                    'confirmation' => array(
                        'type' => 'redirect',
                        'locale' => 'ru_RU',
                        'return_url' => 'https://билетюг.рф/orders',
                    ),
                    'capture' => true,
                    'description' => 'Заказ №' . $ticket->id,
                    'metadata' => array(
                        'orderNumber' => $ticket->id
                    ),
                    'receipt' => array(
                        'customer' => array(
                            'full_name' => $this->getUser()->name,
                            'email' => $this->getUser()->email,
                        ),
                        'items' => array(
                            array(
                                'description' => 'Билет на автобус №' . $ticket->id,
                                'quantity' => '1.00',
                                'amount' => array(
                                    'value' => $this->totalTicketPrice * $this->extra_charge_multofactor,
                                    'currency' => 'RUB'
                                ),
                                'vat_code' => '2',
                                'payment_mode' => 'full_payment',
                                'payment_subject' => 'commodity',
                            ),
                        )
                    )
                ),
                $idempotenceKey
            );
            
            $confirmationUrl = $response->getConfirmation()->getConfirmationUrl();

            $ticket->yoo_url = $confirmationUrl;
            $ticket->save();

        } catch (\Exception $e) {
            $this->addError('yoo', 'Ошибка создания платежа для оплаты');
            return;
        }

        $this->redirectRoute('pay-ticket', ['id' => $ticket->id]);
    }

    private function getPhoneOnlyNumbers(): string
    {
        preg_match_all('!\d+!', $this->phone, $matches);
        $phone = implode('', $matches[0]);
        return "8" . substr($phone, 1);
    }

    public function render(): View
    {
        return view('livewire.pages.tickets.create-ticket');
    }

    public function mount(): void
    {
        $this->from = session('trip-from-selected');
        $this->to = session('trip-to-selected');
        $this->trip = session('new-trip');
        $this->passengers[] = $this->getNewPassangerData();
        $this->calculateTotalPrice();

        if (Auth::check()) {
            $this->phone = Auth::user()->phone;
        }

        $settings = Settings::query()->first();
        $this->extra_charge_multofactor = 1 + $settings->getExtraChargeMultiFactor();

        $this->providerId = session('booking-service-provider-id');
    }

}
