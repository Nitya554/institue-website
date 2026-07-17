//PRACTICAL-10,Implement Prim’s algorithm
//230450131006,Bhagat Mehjabin
#include <stdio.h>

int main() {
	int n, start,i,j,cost[20][20];
	printf("Enter number of vertices: ");
	scanf("%d", &n);
	printf("Enter adjacency matrix (0 if no edge):\n");
	for(i=0;i<n;i++){
       	for(j=0;j<n;j++){
		scanf("%d", &cost[i][j]);
       	}
    	}
	printf("Enter starting vertex (0 to %d): ", n - 1);
    	scanf("%d", &start);
	int visited[20] = {0};
	visited[start] = 1;  // start from chosen vertex
    	int edges = 0, minCost = 0;
	printf("\nEdges in MST:\n");
	while(edges<n-1){
       int min=0,a=-1,b=-1;
	for(i=0;i<n;i++){
       	if (visited[i]) {
              	for(j=0;j<n;j++) {
                    		if (!visited[j] && cost[i][j] != 0){
                        	if (min==0||cost[i][j]<min) {
                            	min=cost[i][j];
                            	a=i;
                            	b=j;
                        		}
                    		}	
                	}
            	}
       }

       printf("%d - %d  cost: %d\n", a, b, min);
       minCost += min;
       visited[b] = 1;
       edges++;
	}

	printf("Total cost of MST = %d\n", minCost);
	return 0;
}

