#include <stdio.h>

#define WHITE 0
#define GRAY 1
#define BLACK 2
struct queue {
    int items[50];
    int front, rear;
} q;

void initQueue() {
    q.front = 0;
    q.rear = -1;
}

int isEmpty() {
    return q.rear < q.front;
}

void enqueue(int x) {
    q.items[++q.rear] = x;
}

int dequeue() {
    return q.items[q.front++];
}


void bfs(int G[50][50], int n, int start) {
    int color[50], dist[50], pre[50],u,v,i,j;
    for (u=0; u<n; u++) {
        color[u]=0;
        dist[u]=-1;   // infinity
        pre[u]=-1;    // NILL
    }
    color[start] = 1;
    dist[start] = 0;
    pre[start] = -1;

    initQueue();
    enqueue(start);

    while (!isEmpty()) {
        int u = dequeue();
        for (v=0;v<n;v++) {
            	if (G[u][v] == 1 && color[v] == 0) {
                	color[v] = 1;
                	dist[v] = dist[u] + 1;
                	pre[v] = u;
                	enqueue(v);
            	}
       }
       color[u] = 2;
    }

    printf("Vertex\tDistance\tPredecessor\n");
    for (i = 0; i < n; i++) {
        printf("%d\t%d\t\t%d\n", i, dist[i], pre[i]);
    }
}
int main() {
    int G[50][50], n, start,i,j;

    printf("Enter number of vertices (<=50): ");
    scanf("%d", &n);

    printf("Enter adjacency matrix:\n");
    for (i = 0; i < n; i++) {
       for ( j = 0; j < n; j++) {
       	scanf("%d", &G[i][j]);
       }
    }

    printf("Adjacency Matrix:\n");
    for (i = 0; i < n; i++) {
       	for (j = 0; j < n; j++) {
            		printf("%d ", G[i][j]);
        	}
       	printf("\n");
     	}

    printf("Enter starting vertex (0 to %d): ", n - 1);
    scanf("%d", &start);

    bfs(G, n, start);

    return 0;
}

