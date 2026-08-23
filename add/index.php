<?php

if(isset($_POST['fetchDistance']) && $_POST['fetchDistance'] != ''){
  $locations = array(
    'spokane',
    'lancaster',
    'willowbrook_mall',
    'alderwood_mall', 
    'kings_plaza',
    'south_plains_mall',
    'freehold_raceway',
    'fox_river_mall', 
    'outlets_mississippi',
    'eastview_mall',
    'galleria',
    'clakamas_town_center',
    'countryside_mall',
    'great_lakes_crossing'
  );

  $apiKey = 'AIzaSyAuC8caZkVU5XXXXXXXXXXX';
 
  $origin = $_POST['userLat'].','.$_POST['userLng'];
  
  $destinations =  $_POST['destinations'];
 
  $apiUrl = 'https://maps.googleapis.com/maps/api/distancematrix/json?units=imperial'
      . '&origins=' . urlencode($origin)
      . '&destinations=' . urlencode($destinations)
      . '&key=' . $apiKey;
 
  // Initialize cURL
  $ch = curl_init();
  curl_setopt_array($ch, [
      CURLOPT_URL => $apiUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT => 10,
      CURLOPT_FOLLOWLOCATION => true,
  ]);
  
  $response = curl_exec($ch);
  $error = curl_error($ch);
  curl_close($ch);
 
  // Handle cURL error
  if ($error) {
      echo 'no-results';
      exit;
  }
 
  $data = json_decode($response, true);
  
  // Check and output results
  if (isset($data['rows'][0]['elements']['status'])) {
      echo 'no-results';
  }else{
      if (isset($data['rows'][0]['elements'])) {
          foreach ($data['rows'][0]['elements'] as $index => $result) {
              if ($result['status'] === 'OK') {
                  //echo "Distance: " . $result['distance']['text'] . "\n";

                  $totalDistance = str_ireplace(" mi", '', $result['distance']['text']);
                  $totalDistance = str_replace(",", "", $totalDistance);
                  $distances[] = $totalDistance;
              }
          }
          $minValue = min($distances);
          // Get index of the smallest value
          $minIndex = array_search($minValue, $distances);

          echo trim($locations[$minIndex]);
      } else {
          echo "no-results";
      }
  }
}

if(isset($_POST['email']) && $_POST['email'] != ''){
    $curl = curl_init();

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phnum'];
    if(isset($_POST['location']) && $_POST['location'] != ''){
      $location = $_POST['location'];
    }else{
      $location = 'US Page';
    }
    
    if(isset($_POST['date'])){
      $date = $_POST['date'];
    }else{
      $date = date('M d Y');
    }

    if(isset($_POST['submitDate'])){
      $submissionDateTime = $_POST['submitDate'];
    }else{
      $submissionDateTime = date("m/d/Y H:i:s");
    }

    $informationSource = $_POST['informationSource'];
    $signupEvent = $_POST['signupEvent'];
    $referrerUrl = $_POST['referrerUrl'];
    $offerCoupon = $_POST['offerCoupon'];

    if($phone != ''){
      $userObj = '{"phone":"'.$phone.'","email":"'.$email.'"}';
    }else{
      $userObj = '{"email":"'.$email.'"}';
    }

    // add subscriber
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.attentivemobile.com/v1/subscriptions',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{"user":'.$userObj.',"signUpSourceId":"1188927","subscriptionType":"MARKETING","singleOptIn":false}',
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer Token',
        'Content-Type: application/json'
      ),
    ));
    $response_subscription = curl_exec($curl);
    curl_close($curl);

    $curl = curl_init();
    // Add custom attributes to subscriber
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://api.attentivemobile.com/v1/attributes/custom',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{"user":{"phone":"'.$phone.'","email":"'.$email.'"}, "properties": {"fullName": "'.$name.'","Zip": "'.$location.'","Date": "'.$date.'","informationSource": "'.$informationSource.'","signupEvent": "'.$signupEvent.'","referrerUrl": "'.$referrerUrl.'","offerCoupon": "'.$offerCoupon.'"},"signUpSourceId":"1188927","subscriptionType":"MARKETING","singleOptIn":false}',
      CURLOPT_HTTPHEADER => array(
        'Authorization: Bearer Token',
        'Content-Type: application/json'
      ),
    ));
    $response = curl_exec($curl);

    curl_close($curl);
    echo $response_subscription;

    $jsonRes = json_decode($response_subscription, true);
    if($jsonRes['status'] == 400){

    }else{
      $curl = curl_init();
      // Get data in Spreadsheet
      $url = "https://script.google.com/macros/s/AKfycbxge65noiTwIVmxQmavPYwb87EN91F8tUrn6CyD97uhiyb3Efu2PUrkXGiROM614jUsoQ/exec?name=" . urlencode($name) . "&email=" . urlencode($email) . "&phnum=" . urlencode($phone) . "&location=" . urlencode($location) . "&signupEvent=" . urlencode($signupEvent). "&signupDate=" . urlencode($submissionDateTime). "&referrerUrl=" . urlencode($referrerUrl). "&informationSource=" . urlencode($informationSource). "&offerCoupon=" . urlencode($offerCoupon);
      curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
      ));
      $spreadsheetResponse = curl_exec($curl);

      curl_close($curl);
    }
}
?>