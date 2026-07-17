import java.util.Scanner;

public class cn_nityapatel {

    public static String findIpv4Class(String ipAddress) {
        // Step 1: Validate the format of the IP address string.
        String[] octets = ipAddress.split("\\.");

        // An IPv4 address must have exactly four octets.
        if (octets.length != 4) {
            return "Invalid IPv4 address: incorrect number of octets.";
        }

        try {
            // Step 2: Convert each octet to an integer and check for validity.
            int firstOctet = Integer.parseInt(octets[0]);

            // Ensure all octets are valid numbers between 0 and 255.
            for (String octet : octets) {
                int num = Integer.parseInt(octet);
                if (num < 0 || num > 255) {
                    return "Invalid IPv4 address: octet out of range (0-255).";
                }
            }

            // Step 3: Determine the class based on the first octet.
            if (firstOctet >= 1 && firstOctet <= 126) {
                return "Class A";
            } else if (firstOctet >= 128 && firstOctet <= 191) {
                return "Class B";
            } else if (firstOctet >= 192 && firstOctet <= 223) {
                return "Class C";
            } else if (firstOctet >= 224 && firstOctet <= 239) {
                return "Class D (Multicast)";
            } else if (firstOctet >= 240 && firstOctet <= 255) {
                return "Class E (Experimental)";
            } else {
                // Handles addresses with a first octet of 0 or 127.
                return "Reserved/Invalid IP address";
            }

        } catch (NumberFormatException e) {
            // Catch the exception if an octet contains non-numeric characters.
            return "Invalid IPv4 address: contains non-numeric characters.";
        }
    }

    /**
     * Main method to demonstrate the functionality of the IPv4 class finder with user input.
     */
    public static void main(String[] args) {
        System.out.println("--- IPv4 Class Finder ---");
        System.out.println("Enter an IPv4 address to find its class. Type 'exit' to quit.");

        Scanner scanner = new Scanner(System.in);
        while (true) {
            System.out.print("Enter IP address: ");
            String userInput = scanner.nextLine();

            if (userInput.equalsIgnoreCase("exit")) {
                break;
            }

            String result = findIpv4Class(userInput);
            System.out.println("The IP address " + userInput + " is in: " + result + "\n");
        }
        scanner.close();
    }
}