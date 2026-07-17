//PRACTICAL-14,Implement knapsack using greedy.
//230450131006,Bhagat Mehjabin
#include <stdio.h>

void knapsack(int n, float weight[], float profit[],int index[], float capacity) {
	float x[20], tp = 0;
	int i;
	float u = capacity;
	for(i=0;i<n;i++)
		x[i] = 0.0;
	for(i=0;i<n;i++) {
		if (weight[i] > u)
			break;
		x[i] = 1.0;          // take full item
		tp += profit[i];
		u -= weight[i];
	}
	if (i<n){
		x[i] = u / weight[i]; // take fraction of last item
		tp += x[i] * profit[i];}
	float final_x[20] = {0};
    	for(i = 0; i < n; i++)
       final_x[index[i]] = x[i];
		printf("\nResult vector: ");
		for(i=0;i<n;i++)
			printf("%.2f\t", final_x[i]);
			printf("\nMaximum profit: %.2f\n", tp);
		}

int main()
{
	int n, i, j;
	float capacity, weight[20], profit[20], ratio[20], temp;
	int index[20], temp_index;
	printf("Enter number of objects: ");
	scanf("%d", &n);
	printf("Enter weight of each object:\n");
	for(i=0;i<n;i++){
		scanf("%f", &weight[i]);
	}
	printf("Enter profit of each object:\n");
	for(i=0;i<n;i++) {
		scanf("%f",&profit[i]);}
	for(i=0;i<n;i++){
		ratio[i] = profit[i] / weight[i];
		index[i]=i;
	}

	printf("Enter capacity of knapsack: ");
	scanf("%f", &capacity);
	// Sort items by ratio in descending order
	for(i=0;i<n;i++){
		for(j=i+1;j<n;j++){
			if(ratio[i]<ratio[j]) {
			// swap ratios
			temp = ratio[i]; ratio[i] = ratio[j]; ratio[j] = temp;
			// swap weights
			temp = weight[i]; weight[i] = weight[j]; weight[j] = temp;
			// swap profits
			temp = profit[i]; profit[i] = profit[j]; profit[j] = temp;
            		temp_index = index[i]; index[i] = index[j]; index[j] = temp_index;
			}
        	}
    	}

	knapsack(n, weight, profit,index, capacity);
	return 0;
}

