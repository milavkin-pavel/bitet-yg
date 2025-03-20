<?php
namespace App\Services\BiletAPI;

use App\Models\Settings;
use Illuminate\Support\Facades\Http;
use function PHPUnit\Framework\returnArgument;

/**
 * BiletAPI
 */
class BiletAPI 
{

	private $baseURL;
	private $login;
	private $password;

	function __construct()
	{
		$settings = Settings::query()->first();

		$this->baseURL = $settings->ticket_api_url;
		$this->login = $settings->ticket_api_login;
		$this->password = $settings->ticket_api_password;

		if (empty($this->baseURL)) {
			throw new \Exception("Empty baseURL", 1);
		}

	}


    /**
     	* @return array
     	* @param string $method
		* @param array<int,mixed> $data
	     */
    private function sendRequest(string $method, array $data = []): array
	{
		$mergeData = array_merge([ "login" => $this->login, "password" => $this->password ],$data);
			
		$response = Http::withoutVerifying()
        ->withBody(json_encode($mergeData))
        ->get($this->baseURL . "/" . $method)
        ->json();

        if(!isset($response['status']) || $response['status'] != 'success'){

        	if (!empty($response['errorText']) && is_string($response['errorText']) ) {
        		throw new BiletAPIException($response['errorText'], 1);
        	}else{
        		throw new BiletAPIException("Другая ошибка", 1);
        	}
        	
        }
        
        if (isset($response['body'])) {
        	return $response['body'];
        }

        return [];
	}
    
    /**
     * @return array
     */
    public function from(): array
	{
		return $this->sendRequest('from');
	}

	/**
     * @return array
     * @param int $idDepartPlace
     */
    public function to($idDepartPlace = null): array
	{
		$data = [];
		if ($idDepartPlace) {
			$data['idDepartPlace'] = $idDepartPlace;
		}
		return $this->sendRequest('to', $data);
	}

	/**
     * @return array
     * @param mixed $idDepartPlace
     * @param mixed $idArrivePlace
     * @param mixed $departDate In format 2019-02-02
     */
    public function gettrip(int $idDepartPlace, int $idArrivePlace, string $departDate): array
	{
		return $this->sendRequest('gettrip', [
			"idDepartPlace" => $idDepartPlace,
			"idArrivePlace" => $idArrivePlace,
			"departDate" => $departDate,
		]);
	}

	public function bookingtickets($uidVedomost, $idDepartPlace, $idArrivePlace, $listSeats)
	{
		return $this->sendRequest('bookingtickets', [
			"idDepartPlace" => $idDepartPlace,
			"idArrivePlace" => $idArrivePlace,
			"uidVedomost" => $uidVedomost,
			"listSeats" => $listSeats,
		]);
	}

	public function payment($uidReservation, $paySystem, $listPassengers, $try = 0)
	{
		return $this->sendRequest('payment', [
			"uidReservation" => $uidReservation,
			"paySystem" => $paySystem,
			"listPassengers" => $listPassengers,
			"try" => $try,
		]);
	}

	public function returntickets($uidTicket, $try = 0)
	{
		return $this->sendRequest('returntickets', [
			"uidTicket" => $uidTicket,
			"try" => $try,
		]);
	}


}