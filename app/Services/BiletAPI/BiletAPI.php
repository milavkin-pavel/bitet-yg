<?php
namespace App\Services\BiletAPI;

use Illuminate\Support\Facades\Http;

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
		$this->baseURL = env('BILET_API_BASE_URL');
		$this->login = env('BILET_API_LOGIN');
		$this->password = env('BILET_API_PASSWORD');
	}


    /**
     	* @return array
     	* @param string $method
		* @param array<int,mixed> $data
	     */
    private function sendRequest(string $method, array $data = []): array
	{
		$mergeData = array_merge([ "login" => $this->login, "password" => $this->password ],$data);
			
		return Http::withoutVerifying()
        ->withBody(json_encode($mergeData))
        ->get($this->baseURL . "/" . $method)
        ->json();
	}
    /**
     * @return array
     */
    public function from()
	{
		return $this->sendRequest('from');
	}


}