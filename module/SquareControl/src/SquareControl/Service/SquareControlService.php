<?php

namespace SquareControl\Service;

use RuntimeException;
use Base\Manager\ConfigManager;
use Base\Manager\OptionManager;
use Base\Service\AbstractService;
use Booking\Manager\BookingManager;
use Booking\Manager\ReservationManager;

class SquareControlService extends AbstractService
{

    protected $cacheKey;
    protected $client;

    protected $configManager;
    protected $optionManager;
    protected $bookingManager;
    protected $reservationManager;

    public function __construct(ConfigManager $configManager, OptionManager $optionManager, BookingManager $bookingManager, ReservationManager $reservationManager)
    {
        $this->configManager = $configManager;
        $this->optionManager = $optionManager;
        $this->bookingManager = $bookingManager;
        $this->reservationManager = $reservationManager;

        $this->cacheKey = "loxone_miniserver_url_" . $this->configManager->get('squareControlID');
		$this->client = new \GuzzleHttp\Client(['timeout' => 5.0]);
    }

    public function deleteDoorCode($bid) {

        $doorCodeUuid = $this->getDoorCodeUuid($bid);

        if ($doorCodeUuid != null) {
            $this->deleteDoorCodeByUuid($doorCodeUuid);
        }

        return false; 

    }

    public function deleteDoorCodeByUuid($doorCodeUuid) {

        $request = $this->configManager->get('deleteDoorCodeRequest');

        $request = str_replace("%%doorCodeUuid%%", $doorCodeUuid, $request);

        // syslog(LOG_EMERG, $request);

        $result = $this->sendRequest($request);

        if ($result && $result['LL']['Code'] == '200') {
           return true;
        }

        return false;

    }

    public function deactivateDoorCode($bid) {

        $doorCodeUuid = $this->getDoorCodeUuid($bid);

        if ($doorCodeUuid != null) {
            $this->deactivateDoorCodeByUuid($doorCodeUuid);
        }

        return false;

    }

    private function deactivateDoorCodeByUuid($doorCodeUuid) {

        $request = $this->configManager->get('deactivateDoorCodeRequest');

        $request = str_replace("%%doorCodeUuid%%", $doorCodeUuid, $request);

        $result = $this->sendRequest($request);

        if ($result && $result['LL']['Code'] == '200') {
           return true;
        }

        return false;

    }

    public function updateDoorCode($bid) {

        $doorCodeUuid = $this->getDoorCodeUuid($bid);

        if ($doorCodeUuid != null) {
            $this->updateDoorCodeByUuid($bid, $doorCodeUuid);
        }

        return false;

    }

    private function updateDoorCodeByUuid($bid, $doorCodeUuid) {

        $request = $this->configManager->get('updateDoorCodeRequest');

        $reservations = $this->reservationManager->getBy(['bid' => $bid], 'date ASC', 1);

        $timebuffer = $this->configManager->get('doorCodeTimeBuffer');
        $doorCodeRequest = $this->configManager->get('createDoorCodeRequest');

        $reservation = current($reservations);

        $reservationTimeStart = explode(':', $reservation->need('time_start'));
        $reservationTimeEnd = explode(':', $reservation->need('time_end'));

        $reservationStart = new \DateTime($reservation->need('date'));
        $reservationStart->setTime($reservationTimeStart[0], $reservationTimeStart[1]);
        $reservationStart->modify('-' . $timebuffer);
        $reservationStart->setTimezone(new \DateTimeZone("UTC"));
        $reservationEnd = new \DateTime($reservation->need('date'));
        $reservationEnd->setTime($reservationTimeEnd[0], $reservationTimeEnd[1]);
        $reservationEnd->modify('+' . $timebuffer);
        $reservationEnd->setTimezone(new \DateTimeZone("UTC"));

        $timeFrom = $reservationStart->getTimestamp();
        $timeTo = $reservationEnd->getTimestamp();

        $request = str_replace("%%bid%%", $bid, $doorCodeRequest);
        $request = str_replace("%%timeFrom%%", $timeFrom, $request);
        $request = str_replace("%%timeTo%%", $timeTo, $request);
        $request = str_replace("%%doorCodeUuid%%", $doorCodeUuid, $request);

        $result = $this->sendRequest($request);

        if ($result && $result['LL']['Code'] == '200') {
           return true;
        }

        return false;

    }

    public function getAllDoorCodes() {

        $request = $this->configManager->get('getDoorCodesRequest');
        $result = $this->sendRequest($request);

        if ($result && $result['LL']['Code'] == '200') {
            $codes = json_decode($result['LL']['value']);
            return array_reverse($codes);
        }
        return null;
    }

    public function getInactiveBookingDoorCodes() {

        $codes = $this->getInactiveDoorCodes();

        $inActiveBookingDoorCodes = array();

        if ($codes) {
          foreach($codes as $code) {

            if (strpos($code->name, 'booking-') === 0) {
                $inActiveBookingDoorCodes[] = $code;
            }
          }
        }

        return $inActiveBookingDoorCodes;

    }    

     public function getInactiveDoorCodes() {

        $codes = $this->getAllDoorCodes();

        $inActiveDoorCodes = array();

        if ($codes) {
          foreach($codes as $code) {
            if ($code->isActive == false) {
                $inActiveDoorCodes[] = $code;
            }
          }
        }

        return $inActiveDoorCodes;

    }

    private function getDoorCodeUuid($bid) {

        $codes = $this->getAllDoorCodes();

        // search for bid in result
        if ($codes) {
          foreach($codes as $code) {
            if ($code->name === 'booking-' . $bid) {
                return $code->uuid;        
            }    
          }
        }    
        return null;
    }

    public function removeInActiveDoorCodes() {

        $codes = $this->getInActiveDoorCodes();

        if ($codes) {
          foreach($codes as $code) {
            $this->deleteDoorCodeByUuid($code->uuid);
          }
        }

    }

    public function removeInActiveBookingDoorCodes() {

        $codes = $this->getInActiveBookingDoorCodes();

        if ($codes) {
          foreach($codes as $code) {
            $this->deleteDoorCodeByUuid($code->uuid);
          }
        }

    } 

    private function sendRequest($request) {
        try {
            $baseUrl = $this->getMiniserverUrl();
            return $this->executeRequest($baseUrl . '/' . $request);
        }
        catch (\Exception $e) {
            // Bei Verbindungsfehler Cache-Eintrag entfernen und einmalig erneuern
            $this->removeCachedUrl();
            $baseUrl = $this->getMiniserverUrl();

            return $this->executeRequest($baseUrl . '/' . $request);
        }

        return false;
    }

    private function executeRequest($request) {
        try {
        	$auth_user = $this->configManager->get('squareControlAuthUser');
        	$auth_pw = $this->configManager->get('squareControlAuthPw');

        	$http_res = $this->client->request('GET', $request, [
           		'auth' => [$auth_user, $auth_pw],
           		// Optional, falls das Zertifikat bei direkter IP-Weiterleitung abweicht:
           		// 'verify' => false
        	]);

        	$http_status = $http_res->getStatusCode();
        	if ($http_status == 200) {
           		$result = json_decode($http_res->getBody(), true);
           		return $result;
        	}
		}
        catch (\Exception $e) {
            # catch all
            //syslog(LOG_EMERG, $e->getMessage());
        }

        return false;
    }   

    private function getCacheFile()
    {
        return getcwd() . '/data/cache/' . md5($this->cacheKey) . '.miniserver';
    }

    private function readCachedUrl()
    {
        $file = $this->getCacheFile();
        $ttl = (int) $this->configManager->get('squareControlBaseUriCacheTime');

        if (! is_file($file) || ($ttl > 0 && filemtime($file) + $ttl < time())) {
            return null;
        }

        $url = file_get_contents($file);

        return $url === false || $url === '' ? null : $url;
    }

    private function writeCachedUrl($url)
    {
        // A failed write only means the URL is resolved again next time
        @file_put_contents($this->getCacheFile(), $url, LOCK_EX);
    }

    private function removeCachedUrl()
    {
        if (is_file($this->getCacheFile())) {
            @unlink($this->getCacheFile());
        }
    }

    private function getMiniserverUrl()
    {
        $client = new \GuzzleHttp\Client();

        // 1. Gecachte URL aus dem Storage abrufen
        $cachedUrl = $this->readCachedUrl();
        if ($cachedUrl !== null) {
            return $cachedUrl;
        }

        // 1. Ziel-URL über dns.loxonecloud.com ermitteln (ohne Redirect zu folgen)
        $initialResponse = $this->client->request('GET', $this->configManager->get('squareControlBaseUri') . '/' . $this->configManager->get('squareControlID'), [
           'allow_redirects' => false,
           'http_errors' => false
        ]);

        if ($initialResponse->getStatusCode() === 307 && $initialResponse->hasHeader('Location')) {
           // Basis-URL des Miniservers extrahieren (z.B. https://loxonecloud.com)
           $targetUrl = rtrim($initialResponse->getHeaderLine('Location'), '/');

           // 3. URL im Cache speichern
           $this->writeCachedUrl($targetUrl);

           return $targetUrl;
        } else {
           throw new RuntimeException(
              "Loxone DNS-Auflösung fehlgeschlagen. Status: " . $initialResponse->getStatusCode()
           );
        }
    } 
    
    public function createDoorCode($bid, $doorCode) {

        $reservations = $this->reservationManager->getBy(['bid' => $bid], 'date ASC', 1);

        $timebuffer = $this->configManager->get('doorCodeTimeBuffer');
        $doorCodeRequest = $this->configManager->get('createDoorCodeRequest');

        $reservation = current($reservations);

        $reservationTimeStart = explode(':', $reservation->need('time_start'));
        $reservationTimeEnd = explode(':', $reservation->need('time_end'));

        $reservationStart = new \DateTime($reservation->need('date'));
        $reservationStart->setTime($reservationTimeStart[0], $reservationTimeStart[1]);
        $reservationStart->modify('-' . $timebuffer);
        $reservationStart->setTimezone(new \DateTimeZone("UTC"));
        $reservationEnd = new \DateTime($reservation->need('date'));
        $reservationEnd->setTime($reservationTimeEnd[0], $reservationTimeEnd[1]);
        $reservationEnd->modify('+' . $timebuffer);
        $reservationEnd->setTimezone(new \DateTimeZone("UTC"));

        $timeFrom = $reservationStart->getTimestamp();
        $timeTo = $reservationEnd->getTimestamp();

        $request = str_replace("%%bid%%", $bid, $doorCodeRequest);
        $request = str_replace("%%doorCode%%", $doorCode, $request);
        $request = str_replace("%%timeFrom%%", $timeFrom, $request);
        $request = str_replace("%%timeTo%%", $timeTo, $request);

        $result = $this->sendRequest($request);

        if ($result && $result['LL']['Code'] == '200') {
           return true;
        }

        return false;

    }    

}
