# ludo_server.py
import socket
import threading
import random

players = []
turn = 0  # Whose turn (0 = player1, 1 = player2)

def handle_player(conn, player_id):
    global turn
    try:
        conn.send(f"Welcome Player {player_id+1}!".encode())

        while True:
            data = conn.recv(1024).decode()
            if not data:
                print(f"Player {player_id+1} disconnected.")
                break

            if data.upper() == "ROLL" and turn == player_id:
                dice = random.randint(1, 6)
                message = f"Player {player_id+1} rolled a {dice}"
                print(message)

                # Send message to all players
                for p in players:
                    try:
                        p.send(message.encode())
                    except:
                        pass

                # Switch turn
                turn = (turn + 1) % 2
            else:
                conn.send("Not your turn!".encode())
    except:
        print(f"Player {player_id+1} connection error.")
    finally:
        conn.close()

def start_server():
    global players
    server = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    server.bind(("0.0.0.0", 12345))
    server.listen(2)
    print("Ludo server started, waiting for players...")

    while len(players) < 2:
        conn, addr = server.accept()
        print(f"Player connected from {addr}")
        players.append(conn)
        threading.Thread(target=handle_player, args=(conn, len(players)-1), daemon=True).start()

    print("Both players connected! Game started.")

start_server()