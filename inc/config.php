<?php

class ConfigLoader
{
    private const CONFIG_BASE64 = 'eyJzaWQiOiIxMDg4MjA4IiwiY24iOiI0MDk0MDk3MDQxNyIsInBrIjoiLS0tLS1CRUdJTiBSU0EgUFJJVkFURSBLRVktLS0tLVxuTUlJQ1hRSUJBQUtCZ1FEWTdrd1ZSSk1reHlUUmNJRElyMVVcL1BkM1FaMWUyS2FUSExYUEhSMW81Sk8wQVhweXdcbjZQY2tiN21Ec0l3SzdlajluUUNDbHdsZmF0WUNYS1RrdkVTXC8xOWJQUlZHU0Y2NGVoeXNVUGUxWUlXRmo0TnlxXG5OTGgzbzRTQUwxbzNOZ3loMUJTVlFQd3l3QWJJSzZhM3RUODg1ZnNCVkhCbGNMQWIra2pNc29LV3hRSURBUUFCXG5Bb0dBTlRGSmlyV0Q5eksxdm4xOXRyZjNpVWhjU2F2dGdBZDZGalQ0XC9OWnNNekx3d25Sd3E1aVVjV1RMOHBTcFxuNGt3d0kzQUtIZnQzR3VTUmtZYXlFRHh5QnJ6K1htRkpHb25CUmErbEJnNlk4RmVOTmgyejdNTmNRUCtqVElcL3dcbm9LT3p0YXZVSjg2NUlzWHgwZHIzakRrOWNzdkxLZ3lQczFnK0ZWMEJ0YnlTYllFQ1FRRHpmcGk3YTU2U2VGVXdcbkw0STdxMVJMT0lYVlk2Sk94ZDJCSkxXZGpCbDVHZzlCOVpId0tuZU9HZjVZdlFhN21WXC9NYlg5XC9ZQ1NjT04yb1xuRnN0d2ZyTFJBa0VBNUJKeXdyN3N3SkhHNTEwWnRZMnphWjRlcE1EbXBhc3FOYTFPRWdadnZmWW1vbWVZNHlQWVxuRTB3bWZtMlRSTCtqYVk0dHdhb1Q2RXJOM2h3ckptdlp0UUpBY2h0Smg4c1BMS1NuaDBVOFNxb25mbmltZnpHSlxueGxDRFZSblc0bFhkT2hzME96elJmekxuZ1wvZzZjV3RqMUZZenhxRXB0bzlmbUxZdGFiQUU5bHJwZ1FKQkFKSk9cbjYyUFhDeFgxN24xWmtqYVBzbnFjdnRlK0Q3aFRkMzU3c011TGFYK1pPdXVRUGRub2txSytoU3N4cVwvbThYbDVHXG5vVFwvTmxYdTlFUmZkUmlrZG9za0NRUURjWTExaDZ0eEc4NStPMG1FU0R1Y21GR21GSWpZRHdHZEhEN3pkVFpsVVxuSEM5Y25tZVNYc3QzZDNEWW9ua0haVktsZHErbHg1NEVpMnRuZ0FGSm5nTTZcbi0tLS0tRU5EIFJTQSBQUklWQVRFIEtFWS0tLS0tXG4iLCJwYyI6Ii0tLS0tQkVHSU4gQ0VSVElGSUNBVEUtLS0tLVxuTUlJQ0RUQ0NBWGFnQXdJQkFnSUVSSHBQNWpBTkJna3Foa2lHOXcwQkFRc0ZBREFkTVFzd0NRWURWUVFHRXdKQ1xuUnpFT01Bd0dBMVVFQ2hNRmJYbFFUMU13SGhjTk1qVXhNREExTVRJMU1UTTJXaGNOTXpVeE1EQXpNVEkxTVRNMlxuV2pBZE1Rc3dDUVlEVlFRR0V3SkNSekVPTUF3R0ExVUVDaE1GYlhsUVQxTXdnWjh3RFFZSktvWklodmNOQVFFQlxuQlFBRGdZMEFNSUdKQW9HQkFLdHdiMmVhQzNTQ2xTRDhmY25kVmhXdXFiTkhyUVk2ZldVbW5Oc2RBeUFpQWxpSlxuK25QVUVWemJpektPcEFyeXBONFRYYjM2cFdOeUFxMTFyRW5vMGVSakpTT3lGYWwra0pGeVRJNEwzK0RkZ3dadFxuSXJ0bjMzZ3RjTTVpUWl5Y1hjTk1zcWpTT1c0VlFMSkFlcUNZVUdiZ3JBdHVHUEhFTzJOOWE4Vys5RG5kQWdNQlxuQUFHaldqQllNQjBHQTFVZERnUVdCQlN1cCtYbnlqbDYybFp0YzFNOWxYYkt5dGMrdVRBZkJnTlZIU01FR0RBV1xuZ0JTdXArWG55amw2MmxadGMxTTlsWGJLeXRjK3VUQUpCZ05WSFJNRUFqQUFNQXNHQTFVZER3UUVBd0lFOERBTlxuQmdrcWhraUc5dzBCQVFzRkFBT0JnUUFYNWJVRWlkNldueEhsenVia3MyMHVIbXA3YjFxd3RrZ2h1R0hnTFY5dlxuNmJ1MjBqN0lldTQ0S25MUkVUWWU3cmxVYkJ1bWtaeEdST2JxTk4yREkrMGNYeVp1ZXBtZWNVRDFBK29veFpMSVxuWm14S215cmtkTjRaXC92cjlGb0k2RDlUVlZjaVgrUEwyeHhkVUwxbVZ6R2lCSVRndkllOUxpWkRqUk9HaSs5TTdcbnBBPT1cbi0tLS0tRU5EIENFUlRJRklDQVRFLS0tLS1cbiIsImlkeCI6IjEifQ==';
    private array $config;

    public function __construct()
    {
        $this->config = json_decode(base64_decode(self::CONFIG_BASE64), true);
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function getKey(string $key): ?string
    {
        return $this->config[$key] ?? null;
    }

    public function getPrivateKey(): ?string
    {
        return $this->getKey('pk');
    }

    public function getCertificate(): ?string
    {
        return $this->getKey('pc');
    }

    public function getSid(): ?string
    {
        return $this->getKey('sid');
    }

    public function getCn(): ?string
    {
        return $this->getKey('cn');
    }

    public function getIdx(): ?string
    {
        return $this->getKey('idx');
    }
}
