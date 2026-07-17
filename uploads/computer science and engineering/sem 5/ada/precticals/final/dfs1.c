//PRACTICAL-13,Implement DFS algorithm.
//230450131006,Bhagat Mehjabin
#include <stdio.h>

int G[50][50], visited[50], stack[50];
int top = -1;

void push(int v) {
    stack[++top] = v;
}

int pop() {
    return stack[top--];
}

int isEmpty() {
    return top == -1;
}

void DFS(int start, int n) {
    	int i, u;
    	for (i = 0; i < n; i++) 
       	 visited[i] = 0;
   	push(start);

    	printf("DFS Traversal: ");
    	while (!isEmpty()) {
        	u = pop();
       if (!visited[u]) {
       	printf("%d ", u);
       	visited[u] = 1;
       }
       for (i = n - 1; i >= 0; i--) {
            	if (G[u][i] == 1 && !visited[i]) {
              push(i);
            }
        }
    }
    printf("\n");
}

int main() {
	int n, i, j, start;

	printf("Enter number of vertices: ");
	scanf("%d", &n);

    	printf("Enter adjacency matrix:\n");
    	for (i = 0; i < n; i++) {
        	for (j = 0; j < n; j++) {
            		scanf("%d", &G[i][j]);
        	}
    	}

    	printf("Enter starting vertex (0 to %d): ", n - 1);
    	scanf("%d", &start);

    	DFS(start, n);

    	return 0;
}

