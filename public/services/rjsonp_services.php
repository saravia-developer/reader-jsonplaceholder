<?php
namespace RJSONP\Pub;

use Exception;

class RJSONP_Services
{

  public function get_data(): array
  {
    $response = $this->request(RJSONP_REST_API);

    return json_decode(
      wp_remote_retrieve_body($response),
      true
    );
  }

  private function request(string $url): array
  {
    $response = wp_remote_get($url);

    if (is_wp_error($response)) {
      throw new Exception($response->get_error_message());
    }

    $status = wp_remote_retrieve_response_code($response);

    if ($status !== 200) {
      throw new Exception("Error HTTP: {$status}");
    }

    return $response;
  }

}