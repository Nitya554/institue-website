# client.py
import socket
import threading

def receive_messages(sock):
    while True:
        try:
            msg = sock.recv(1024).decode()
            if not msg:  # If server closes connection
                print("Server closed the connection.")
                break
            print("\n" + msg)
        except:
            print("Error receiving data. Connection closed.")
            break

def start_client():
    sock = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    sock.connect(("127.0.0.1", 12345))  # Replace with server IP for LAN

    threading.Thread(target=receive_messages, args=(sock,), daemon=True).start()

    while True:
        action = input("Type ROLL to roll dice: ").strip().upper()
        if action == "ROLL":
            sock.send(action.encode())
        else:
            print("Invalid command. Type ROLL to play.")

start_client()